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
use App\Services\Wallmart\WalmartService;
use App\Services\Wallmart\WalmartFieldMappingService;
use App\Services\Wallmart\WalmartFormBuilderService;
use App\Http\Controllers\AizUploadController;
use App\Services\Wallmart\SchemaParserService;
use App\Services\Wallmart\HtmlBuilderService;
use App\Models\Product;
/*** Controller for managing Amazon listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Amazon's Selling Partner API for product listings.
 ***/

class WallmartListingProductController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $apiEndpoint;
    private $marketplaceId;
    protected SchemaParserService $schemaParser;
    protected HtmlBuilderService $htmlBuilder;

    public function __construct()
    {        
        $this->clientId = env('WALMART_CLIENT_ID');
        $this->clientSecret = env('WALMART_CLIENT_SECRET');
        $this->apiEndpoint = env('WALMART_API_ENDPOINT');
        $this->marketplaceId = env('WALMART_MARKETPLACE_ID');        
    }

    public function create(){
           return view('backend.product.products.Wallmart.create');
    }

    public function getSchemabyProductType(Request $request)
    {        
        $productType = $request->input('productType');
        $itemName=$request->itemName;
        $productTypeText=$request->productTypeText;
        if (!$productType) { return response()->json(['status' => 'error', 'message' => 'Missing productType']); }
        $type=strtolower($productType);
        return view("backend.product.products.Wallmart.Partials.".$type.'_full',['productType' => $productType,'itemName' => $itemName,'productTypeText'=>$productTypeText])->render();
    }

    public function submitDraftDirect(Request $request){
        $productType=$request->productType;         
        $payload = Arr::except($request->all(), ['_token','button','productType','productType2']);
         $this->convertNumericFields($payload);         
        $sku=$payload['MPItem'][0]['Orderable']['sku'];
        $number_Data=[
            'MPItem[0][Visible]['.$productType.'][assembledProductHeight][measure]',
            'MPItem[0][Visible]['.$productType.'][assembledProductLength][measure]',
            'MPItem[0][Visible]['.$productType.'][assembledProductWeight][measure]',
            'MPItem[0][Visible]['.$productType.'][assembledProductWidth][measure]',
            'MPItem[0][Visible]['.$productType.'][countPerPack]',
            'MPItem[0][Visible]['.$productType.'][netContent][productNetContentMeasure]',
            'MPItem[0][Orderable][price]',
            'MPItem[0][Orderable][ShippingWeight]',
            'MPItem[0][Visible]['.$productType.'][assembledProductHeight][measure]',
            'MPItem[0][Visible]['.$productType.'][diaphragm_size][measure]',
        ];
        

    foreach ($number_Data as $flatKey) {
        $keys = preg_split('/\]\[|\[|\]/', $flatKey, -1, PREG_SPLIT_NO_EMPTY);
        $ref = &$payload;

        foreach ($keys as $key) {
            if (!isset($ref[$key])) {continue 2; }
            $ref = &$ref[$key];
        }

        if (is_numeric($ref)) { $ref += 0; }
    }

        // get image and process        
         if (env('FILESYSTEM_DRIVER') != 'local') { 
            $imagesurl_controller = new AizUploadController();
            
            $mainImageUrl=$payload['MPItem'][0]['Visible'][$productType]['mainImageUrl'];
            $mainImageUrl_Link=$imagesurl_controller->get_files_url($mainImageUrl);
            $mUrl=array_column($mainImageUrl_Link, 'file_name'); 
            $payload['MPItem'][0]['Visible'][$productType]['mainImageUrl']=$mUrl[0];
            
            $productSecondaryImageURL=$payload['MPItem'][0]['Visible'][$productType]['productSecondaryImageURL'][0];
            $productSecondaryImageURL_Link=$imagesurl_controller->get_files_url($productSecondaryImageURL);            
            $psUrl=array_column($productSecondaryImageURL_Link, 'file_name'); 
            $payload['MPItem'][0]['Visible'][$productType]['productSecondaryImageURL']=$psUrl;    
        }
        else{
            // $imagesurl_controller = new AizUploadController();
            
            // $mainImageUrl=$payload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['mainImageUrl'];
            // $mainImageUrl_Link=$imagesurl_controller->get_files_url($mainImageUrl);
            // $mUrl=array_column($mainImageUrl_Link, 'file_name'); 
            // $payload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['mainImageUrl']=$mUrl[0];
            
            // $productSecondaryImageURL=$payload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productSecondaryImageURL'][0];
            // $productSecondaryImageURL_Link=$imagesurl_controller->get_files_url($productSecondaryImageURL);            
            // $psUrl=array_column($productSecondaryImageURL_Link, 'file_name'); 
            // $payload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productSecondaryImageURL']=$psUrl;    
        }
        // get image and process

        // remove null from payload
        $payload= $this->removeNulls($payload);
        // remove null from payload
        
        // dd($payload);


        $result = (new WalmartService())->submitFeed($payload);
        if($result){

            //   $product = Product::updateOrCreate([
            //     'title' => $payload['MPItem'][0]['Visible'][$productType]['productName'],
            //     'sku' => $payload['MPItem'][0]['Orderable']['sku'],
            //     'upc' =>   $payload['MPItem'][0]['Orderable']['productIdentifiers']['productId'],
            //     'description' => $payload['MPItem'][0]['Visible'][$productType]['shortDescription'],
            //     'photos' => $payload['MPItem'][0]['Visible'][$productType]['mainImageUrl'].','.implode(",",$payload['MPItem'][0]['Visible'][$productType]['productSecondaryImageURL']),
            //     'unit_price' => $payload['MPItem'][0]['Orderable']['price'],
            //     'purchase_price' => $payload['MPItem'][0]['Orderable']['price']
            //     ]);
            $product = Product::updateOrCreate(
    [
        // These are the unique identifiers used to check if the product exists
        'sku' => $payload['MPItem'][0]['Orderable']['sku'],
        'upc' => $payload['MPItem'][0]['Orderable']['productIdentifiers']['productId'],
    ],
    [
        // These fields will be updated or set on creation
        'title' => $payload['MPItem'][0]['Visible'][$productType]['productName'],
        'description' => $payload['MPItem'][0]['Visible'][$productType]['shortDescription'],
        'photos' => $payload['MPItem'][0]['Visible'][$productType]['mainImageUrl'] . ',' . implode(",", $payload['MPItem'][0]['Visible'][$productType]['productSecondaryImageURL']),
        'unit_price' => $payload['MPItem'][0]['Orderable']['price'],
        'purchase_price' => $payload['MPItem'][0]['Orderable']['price'],
    ]
);




        // CREATE A ENTRY FOR AMAZON LISTING STATUS  
        $listingStatus = new MarketplaceListingStatus();
        $listingStatus->create([
        'product_id'=>$product->id,
        'marketplace'   => 'Wallmart',
        'sku'           => $sku,
        'status'        => 'Submitted',
        'submissionId'  => $result['feedId'],
        'issues'        => null,
        'payload_data'  => json_encode($payload ?? [], JSON_UNESCAPED_UNICODE)
        ]);
        // CREATE A ENTRY FOR AMAZON LISTING STATUS

      
        }
         return response()->json(['status' => 'success','result'   => $result], 200);        
    }

    private function convertNumericFields(array &$data)
{
    foreach ($data as $key => &$value) {
        $skip=['frequency_response_range'];        
        if(!in_array($key,$skip)){
            if (is_array($value)) {
                $this->convertNumericFields($value);
            } else {
                // Heuristic: convert if value is numeric and key suggests it's a number field
                if (is_numeric($value) && $this->isLikelyNumberField($key)) {
                    $value = $value + 0; // Converts to int or float automatically
                }
            }
        }        
    }
}

private function isLikelyNumberField(string $key): bool
{
    return preg_match('/(price|weight|amount|total|cost|measure|rating|capacity|power|impedance|count)/i', $key);
}



    public function removeNulls($array) {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = SELF::removeNulls($value);
                // Remove empty arrays after filtering
                if (empty($array[$key])) {
                    unset($array[$key]);
                }
            } elseif (is_null($value)) {
                unset($array[$key]);
            }
        }
        return $array;
    }



    public function getFullPaths($array, $prefix = '') {
        $paths = [];
        foreach ($array as $key => $value) {
            $fullKey = $prefix ? $prefix . '[' . $key . ']' : $key;
            if (is_array($value)) {
                $paths = array_merge($paths, $this->getFullPaths($value, $fullKey));
            } else {
                $paths[] = $fullKey;
            }
        }
        return $paths;
    }

    public function listOnWallMart(){
        $sessionData = session('listOnChannel_Walmart');
        $masterPayLoad = $sessionData['payload'] ?? null;
        $sku = $sessionData['sku'] ?? null;
        $payload = json_decode($masterPayLoad, true);
        $payload['sku']=$sku;
        $mapper = new WalmartFieldMappingService($payload);
        $walmartPayload = $mapper->map();
        // $a=$this->submitlistOnWallMart($walmartPayload);
        // dd($a);
        return view('backend.product.products.Wallmart.liston',compact('walmartPayload'));
    }


    public function getProductType(Request $request){
        $keyword=$request->keyword;
        $productType = (new WalmartService())->searchProductType($keyword);        
        dd($productType);
    }

    public function createToken(){        
        $token = (new WalmartService())->getAccessToken();
        dd($token);                 
    }

    public function getProductRecommendations(Request $request){
        $productName = $request->productName;
        $productType = (new WalmartService())->getProductRecommendations($productName);
        $productTypes = collect($productType['items'] ?? [])
        ->pluck('productType')->filter()->unique()->values()->all();
         $options = [];

    foreach ($productTypes ?? [] as $type) {
        if (isset($type)) {
            $options[] = [
                'value' => $type,
                'label' => $type
            ];
        }
    }
    return response()->json(['status' => 'success','options' => $options]);            
    }

     
    public function getProductSchema(Request $request)
    {        
        $productType = $request->productType;
        $productSchema = (new WalmartService())->getSpec($productType);
        $this->schemaParser = new SchemaParserService($productSchema,$productType);
        $fields = $this->schemaParser->parseSchema();        
        return response()->json(['status' => 'success','visible'=>$fields[0],'searchable'=>$fields[1]]);            
    }
    






}
