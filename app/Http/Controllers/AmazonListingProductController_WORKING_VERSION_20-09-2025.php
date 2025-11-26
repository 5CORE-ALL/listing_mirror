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
 

    public function submitDraft(Request $request){
     
        $marketplaceId = $this->marketplaceId;
        $amazon = new AmazonProductService();   
        $requestPayload = $request->all(); 

        $productType = $requestPayload['productType'];
        $searchKeyword = $requestPayload['searchbykeyword'];
        $sku=$requestPayload['sku'];
        
        $input = Arr::except($request->all(), ['sku','productType','searchbykeyword','_token','button']);
        $sampleAttributes = AmazonProductPayloadHelper::getPayloadForType($productType, $marketplaceId);
        $result = $this->mergeIntoSampleAttributes($sampleAttributes, $input, $marketplaceId);
        $url="https://guitarshopstores.com/public/uploads/all/AO6aPptTvPV5Pj7fNUnYUcbvRlnUlIibkEmHEdyT.jpg";
        
array_walk_recursive($result, function (&$value, $key) use ($url) {
    if ($key === 'media_location') {
        $value = $url;
    }
});

$payload=$this->flattenArray($result);
// dd(json_encode($result));
        return $this->amazonsubmitDraftProcess($payload,$sku,$productType);
        
        // $finalPayload = [
        //     'productType'  => $productType,
        //     'attributes'   => $attributes,
        //     'requirements' => 'LISTING_PRODUCT_ONLY'
        // ];
        // return response()->json(['status' => 'ok', 'payload' => $finalPayload]);
    }

    private function mergeIntoSampleAttributes(array $sample, array $input, string $marketplaceId): array
{
    $payload = $sample;
    $final=[];
    foreach ($input as $key => $eInput) {
        $inputValue=$eInput;
        $sample1=$sample[$key];
        // $final=array_merge($inputValue,$sample1);
        if(isset($sample1[0]["value"])){
            $final[$key]=$sample1;
             $final[$key][0]["value"]=$inputValue[0]["value"];
        }

        if(isset($sample1[0]["type"])){
            $final[$key]=$sample1;
             $final[$key][0]["type"]=$inputValue[0]["type"];
        }

         if(isset($sample1[0]["type"]) && isset($sample1[0]["value"])){
            $final[$key]=$sample1;
            $final[$key][0]["value"]=$inputValue[0]["value"];
             $final[$key][0]["type"]=$inputValue[0]["type"];
        }

        if(isset($sample1[0]["unit"])){
            $final[$key]=$sample1;
             $final[$key][0]["unit"]=$inputValue[0]["unit"];
        }

           if(isset($sample1[0]["unit"]) && isset($sample1[0]["value"])){
            $final[$key]=$sample1;
            $final[$key][0]["value"]=$inputValue[0]["value"];
             $final[$key][0]["unit"]=$inputValue[0]["unit"];
        }
        
        if(is_array($sample1) && $key=='bullet_point')
        {   
            for($i=0;$i<count($sample1);$i++){
                $final[$key][$i]["value"]=$inputValue[$i]["value"];
            }
        }

        if(is_array($sample1) && $key=='main_product_image_locator')
        {   
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];            
        }


        if(is_array($sample1) && $key=='other_product_image_locator_1')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_2')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_3')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_4')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
        }

           if(is_array($sample1) && $key=='other_product_image_locator_5')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
        }

           if(is_array($sample1) && $key=='other_product_image_locator_6')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
        }

           if(is_array($sample1) && $key=='other_product_image_locator_7')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
        }

           if(is_array($sample1) && $key=='other_product_image_locator_8')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
        }

        if(isset($sample1[0]["quantity"]) && isset($sample1[0]["fulfillment_channel_code"]) && $key=="fulfillment_availability"){
          $final[$key]=$sample1;
            $final[$key][0]["quantity"]=$inputValue[0]["quantity"];
             $final[$key][0]["fulfillment_channel_code"]=$inputValue[0]["fulfillment_channel_code"];
        }

        // isset($sample1[0]["currency"]) && isset($sample1[0]["our_price"]) &&
        if(isset($sample1[0]['currency']) && $key=="purchasable_offer" && isset($sample1[0]['our_price'][0]['schedule'][0]['value_with_tax'])){
            $final[$key]=$sample1;
            $final[$key][0]['currency']=$inputValue[0]['currency'];
            $final[$key][0]['our_price'][0]['schedule'][0]['value_with_tax']=$inputValue[0]['our_price'][0]['schedule'][0]['value_with_tax'];
        }

         if (is_array($sample1) && $key == "item_package_dimensions") {
    $final[$key] = $sample1; // पहले copy कर लिया

    foreach ($sample1[0] as $keyIndex => $subkey) {
        if (isset($inputValue[0][$keyIndex]["value"])) {
            $final[$key][0][$keyIndex]["value"] =
                $inputValue[0][$keyIndex]["value"];
        }

        if (isset($inputValue[0][$keyIndex]["unit"])) {
            $final[$key][0][$keyIndex]["unit"] =
                $inputValue[0][$keyIndex]["unit"];
        }
    }
}

    }
    // dd($final);
    return $final;
}

private function flattenArray(array $array): array {
    foreach ($array as $key => $value) {
        // If it's an array with only one item
        if (is_array($value) && count($value) === 1) {
            $inner = reset($value); // get the first element

            // If the inner value is an array with 'value' key, replace with it
            if (is_array($inner) && isset($inner['value'])) {
                $array[$key] = $inner['value'];
            } 
            // If the inner value is an array with single element, recurse
            elseif (is_array($inner) && count($inner) === 1) {
                $array[$key] = SELF::flattenArray($inner);
            } 
            else {
                $array[$key] = $inner;
            }
        }
        // If value is array with multiple items, recurse
        elseif (is_array($value)) {
            $array[$key] = SELF::flattenArray($value);
        }
    }

    return $array;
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