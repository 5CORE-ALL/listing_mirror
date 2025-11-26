<?php

namespace App\Http\Controllers;

use Log;
use Auth;
use Image;
use Storage;
use Response;
use Carbon\Carbon;
use App\Models\Upload;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use CoreComponentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use JsonSchema\Constraints\Factory;
use Illuminate\Support\Facades\Http;
use JsonSchema\Constraints\Constraint;
use App\Http\Resources\V2\UploadedFileCollection;

use App\Models\MarketplaceListingStatus;
use App\Services\Amazon\AmazonProductService;
use App\Helpers\AmazonProductPayloadHelper;

/*** Controller for managing Amazon listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Amazon's Selling Partner API for product listings.
 ***/

class AmazonListingProductController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $refreshToken;
    private $accessKeyId;
    private $marketplaceId;
    private $sellerId;    

    public function __construct()
    {        
        $this->clientId = env('SPAPI_LWA_CLIENT_ID');
        $this->clientSecret = env('SPAPI_LWA_CLIENT_SECRET');
        $this->refreshToken = env('SPAPI_LWA_REFRESH_TOKEN');
        $this->marketplaceId = env('SPAPI_LWA_MARKETPLACE_ID');        
        $this->sellerId = env('SPAPI_LWA_SELLER_ID');
    }


    public function findKeyword(Request $request)
    {
        $keyword = $request->input('keyword');
        $amazon = new AmazonProductService();
        $productTypesResponse = $amazon->getProductTypeByKeyword($keyword);    
        $options = [];
        foreach ($productTypesResponse['productTypes'] ?? [] as $type) { 
            if (isset($type['name'], $type['displayName'])) { $options[] = ['value' => $type['name'],'label' => $type['displayName']]; }
        }
        return response()->json(['status' => 'success', 'options' => $options ]);
    }

    public function getSchemabyProductType(Request $request)
    {
        
        $productType = $request->input('productType');
        if (!$productType) { return response()->json(['status' => 'error', 'message' => 'Missing productType']); }

        $amazon = new AmazonProductService();
        $schema = $amazon->getschemaByProductType($productType);
        $schemaJson=json_decode($schema['schema_definition'],true);    
        $masterSchema=json_decode($schema['schema_master'],true);
        $propertyGroups=$masterSchema['propertyGroups'];    
        $required = $schemaJson['required'] ?? [];
        $schemaArray = is_string($schemaJson) ? json_decode($schemaJson, true) : $schemaJson;    

        if (!is_array($schemaArray) || !isset($schemaArray['type'])) {return response()->json(['status' => 'error', 'message' => 'Invalid schema structure']);}
        
        // TEST
        $requiredProperties = [];
        $allProperties = $schemaJson['properties'] ?? [];
        foreach ($required as $requiredField) {
            if (isset($allProperties[$requiredField])) {
                $requiredProperties[$requiredField] = $allProperties[$requiredField];
            }
        }
        
        $allpayload = $this->buildPayload($requiredProperties);
        $issues = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $allpayload);
        $attributes = collect($issues['issues'])->flatMap(fn($issue) => $issue['attributeNames'] ?? [])->unique()->values();    
        foreach ($attributes as $orequiredField) {
            if (isset($allProperties[$orequiredField])) {
                $requiredProperties[$orequiredField] = $allProperties[$orequiredField];
            }
        }

        $minrequirements=array_merge($required,$attributes->toArray());    
        $minrequirements=array_unique($minrequirements);

        $propertyGroupsFiltered=[];

        foreach ($propertyGroups as $groupKey => $group) {
            $filteredProperties = array_values(array_filter(
                $group['propertyNames'],
                fn($prop) => in_array($prop, $minrequirements, true)
            ));

            if (!empty($filteredProperties)) {
                $propertyGroupsFiltered[$groupKey] = [
                    'title' => $group['title'],
                    'description' => $group['description'],
                    'propertyNames' => $filteredProperties,
                ];
            }
        }

        $newRequiredProperties=[];
        foreach ($propertyGroupsFiltered as $groupKey => $group) {
            $groupProperties = [];
            foreach ($group['propertyNames'] as $propertyName) {
                if (isset($requiredProperties[$propertyName])) { $groupProperties[$propertyName] = $requiredProperties[$propertyName]; }
            }
            if (!empty($groupProperties)) { $newRequiredProperties[$groupKey] = $groupProperties; }
        }

        $a=$this->parseSchema($newRequiredProperties);
        // dd();
        // $formFields=$this->generateForm($newRequiredProperties);
        return response()->json([
            // 'status'     => true,
            'amazonForm' => $a,
            'allpayload' => $allpayload,
            'schema'     => $schemaJson]);
    }
 

    public function submitDraft(Request $request)
{
    $marketplaceId = $this->marketplaceId;
    $amazon = new AmazonProductService();   
    $requestPayload = $request->all(); 

    $productType = $requestPayload['productType'];
    $sku = $requestPayload['sku'];

    $input = Arr::except($request->all(), ['sku','productType','searchbykeyword','_token','button']);
    
    $sampleAttributes = AmazonProductPayloadHelper::getPayloadForType($productType, $marketplaceId);
    $result = $this->mergeIntoSampleAttributes($sampleAttributes, $input, $marketplaceId);

    // Replace all media_location URLs
    $url = "https://guitarshopstores.com/public/uploads/all/AO6aPptTvPV5Pj7fNUnYUcbvRlnUlIibkEmHEdyT.jpg";
    $result = $this->replaceMediaLocation($result, $url);

    // Flatten only safe fields
    $payload = $this->flattenArray($result);

    return $this->amazonsubmitDraftProcess($payload, $sku, $productType);
}

// Replace media_location dynamically for main & other images
private function replaceMediaLocation(array $array, string $url): array
{
    foreach ($array as $key => &$value) {
        if (is_array($value)) {
            if (isset($value[0]['media_location'])) {
                $value[0]['media_location'] = $url;
            } else {
                $value = $this->replaceMediaLocation($value, $url);
            }
        }
    }
    return $array;
}

   // Generic flattening for fields like 'value', 'unit', etc.
private function flattenArray(array $array): array
{
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            // Flatten single-item arrays with 'value', 'unit', 'type'
            if (count($value) === 1 && is_array($value[0])) {
                $inner = $value[0];
                if (isset($inner['value']) && isset($inner['unit'])) {
                    $array[$key] = $inner; // keep both value & unit as array
                } elseif (isset($inner['value'])) {
                    $array[$key] = $inner['value'];
                } elseif (isset($inner['type'])) {
                    $array[$key] = $inner['type'];
                } else {
                    $array[$key] = $this->flattenArray($inner);
                }
            } else {
                // Recursively flatten multiple-item arrays
                foreach ($value as $k => $v) {
                    if (is_array($v)) {
                        $value[$k] = $this->flattenArray($v);
                    }
                }
                $array[$key] = $value;
            }
        }
    }
    return $array;
}

// Merge input into sample attributes dynamically
private function mergeIntoSampleAttributes(array $sample, array $input, string $marketplaceId): array
{
    $final = $sample;
    foreach ($input as $key => $inputValue) {
        if (!isset($sample[$key])) continue;

        $sample1 = $sample[$key];

        // Handle single-value fields
        if (isset($sample1[0]['value'])) {
            $final[$key] = $sample1;
            $final[$key][0]['value'] = $inputValue[0]['value'] ?? $sample1[0]['value'];
        }

        // Handle type/unit fields
        if (isset($sample1[0]['type'])) {
            $final[$key][0]['type'] = $inputValue[0]['type'] ?? $sample1[0]['type'];
        }
        if (isset($sample1[0]['unit'])) {
            $final[$key][0]['unit'] = $inputValue[0]['unit'] ?? $sample1[0]['unit'];
        }

        // Handle bullet points
        if ($key === 'bullet_point') {
            foreach ($sample1 as $i => $bullet) {
                $final[$key][$i]['value'] = $inputValue[$i]['value'] ?? $bullet['value'];
            }
        }

        // Handle fulfillment_availability
        if ($key === 'fulfillment_availability') {
            $final[$key][0]['quantity'] = $inputValue[0]['quantity'] ?? $sample1[0]['quantity'];
            $final[$key][0]['fulfillment_channel_code'] = $inputValue[0]['fulfillment_channel_code'] ?? $sample1[0]['fulfillment_channel_code'];
        }

        // Handle purchasable_offer
        if ($key === 'purchasable_offer') {
            $final[$key][0]['currency'] = $inputValue[0]['currency'] ?? $sample1[0]['currency'];
            if (isset($inputValue[0]['our_price'][0]['schedule'][0]['value_with_tax'])) {
                $final[$key][0]['our_price'][0]['schedule'][0]['value_with_tax'] =
                    $inputValue[0]['our_price'][0]['schedule'][0]['value_with_tax'];
            }
        }

        // Handle item_package_dimensions
        if ($key === 'item_package_dimensions') {
            foreach ($sample1[0] as $dimKey => $dimVal) {
                if (isset($inputValue[0][$dimKey]['value'])) {
                    $final[$key][0][$dimKey]['value'] = $inputValue[0][$dimKey]['value'];
                }
                if (isset($inputValue[0][$dimKey]['unit'])) {
                    $final[$key][0][$dimKey]['unit'] = $inputValue[0][$dimKey]['unit'];
                }
            }
        }

        // Handle all image locators dynamically
        if (str_contains($key, 'image_locator')) {
            $final[$key][0]['media_location'] = $inputValue[0]['media_location'] ?? $sample1[0]['media_location'];
        }
    }

    return $final;
}

  public function amazonsubmitDraftProcess($payload,$sku,$productType){
        $amazon = new AmazonProductService();   
    
        $response = $amazon->itempushAsDraft($sku,$productType ,$payload);
        $hasErrors = isset($response['errors']) && !empty($response['errors']);

        // CREATE A ENTRY FOR AMAZON LISTING STATUS  
        $listingStatus = new MarketplaceListingStatus();
        $listingStatus->create([
        'marketplace'   => 'Amazon',
        'sku'           => $sku,
        'status'        => $hasErrors ? json_encode($response['errors'], JSON_UNESCAPED_UNICODE) : ($response['status'] ?? 'SUCCESS'),
        'submissionId'  => $hasErrors ? '' : ($response['submissionId'] ?? ''), 'issues'=> $hasErrors ? '' : json_encode($response['issues'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);

        // CREATE A ENTRY FOR AMAZON LISTING STATUS
        return response()->json($response);
    }


    public function amazonsubmitDraftProcess1(Request $request){
        $amazon = new AmazonProductService();   
    $sku=$request->sku[0]['value'];
    $productType=$request->product_type;
        // $flatInput = $request->all()->except('sku','product_type'); // Laravel auto-parses nested names
        $flatInput = Arr::except($request->all(), ['sku', 'product_type','_token','button']);
        // $flatInput=$flatInput['amazon_attributes'];
        $payload = $flatInput;
        
    foreach ($flatInput as $attribute => $entries) {
        if (is_array($entries)) {
            foreach ($entries as $index => $entry) {
                foreach ($entry as $key => $value) {
                    if (is_array($value)) {
                        foreach ($value as $subKey => $subVal) {
                            $payload[$attribute][$index][$key][$subKey] = $this->unwrapValue($subVal);
                        }
                    } else {
                        $payload[$attribute][$index][$key] = $this->unwrapValue($value);
                    }
                }
            }
        }
    }

    // $issues = $amazon->ItemValidationPreview($sku, $productType, $payload);

        $response = $amazon->itempushAsDraft($sku,$productType ,$payload);
        $hasErrors = isset($response['errors']) && !empty($response['errors']);

        // CREATE A ENTRY FOR AMAZON LISTING STATUS  
        $listingStatus = new MarketplaceListingStatus();
        $listingStatus->create([
        'marketplace'   => 'Amazon',
        'sku'           => $sku,
        'status'        => $hasErrors ? json_encode($response['errors'], JSON_UNESCAPED_UNICODE) : ($response['status'] ?? 'SUCCESS'),
        'submissionId'  => $hasErrors ? '' : ($response['submissionId'] ?? ''), 'issues'=> $hasErrors ? '' : json_encode($response['issues'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);

        // CREATE A ENTRY FOR AMAZON LISTING STATUS
        return response()->json($response);
    }

}