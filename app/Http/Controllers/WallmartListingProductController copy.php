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

    public function __construct()
    {        
        $this->clientId = env('WALMART_CLIENT_ID');
        $this->clientSecret = env('WALMART_CLIENT_SECRET');
        $this->apiEndpoint = env('WALMART_API_ENDPOINT');
        $this->marketplaceId = env('WALMART_MARKETPLACE_ID');        
    }

    public function create(){
      
        // // Pro Audio Speaker Stands
        // $schema = (new WalmartService())->getSpec('Pro Audio Speaker Stands');
        // dd(json_encode($schema));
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
        $payload = Arr::except($request->all(), ['_token','button','productType']);         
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
        if (!isset($ref[$key])) {
            continue 2; // Skip if path is broken
        }
        $ref = &$ref[$key];
    }

    if (is_numeric($ref)) {
        $ref += 0; // Cast to number
    }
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
        // dd($payload);
        // remove null from payload

        $result = (new WalmartService())->submitFeed($payload);
        if($result){
        // CREATE A ENTRY FOR AMAZON LISTING STATUS  
        $listingStatus = new MarketplaceListingStatus();
        $listingStatus->create([
        'marketplace'   => 'Wallmart',
        'sku'           => $sku,
        'status'        => 'Submitted',
        'submissionId'  => $result['feedId'],
        'issues'        => null,
        'payload_data'  => json_encode($payload ?? [], JSON_UNESCAPED_UNICODE)
        ]);
        // CREATE A ENTRY FOR AMAZON LISTING STATUS

        $product = Product::updateOrCreate(
                [
                'title' => $payload['MPItem'][0]['Visible'][$productType]['productName'],
                'sku' => $payload['MPItem'][0]['Orderable']['sku'],
                'description' => $payload['MPItem'][0]['Visible'][$productType]['shortDescription'],
                'photos' => $payload['MPItem'][0]['Visible'][$productType]['mainImageUrl'].','.$payload['MPItem'][0]['Visible'][$productType]['productSecondaryImageURL'],
                'unit_price' => $payload['MPItem'][0]['Orderable']['price'],
                'purchase_price' => $payload['MPItem'][0]['Orderable']['price']
                ]);
        }

         return response()->json(['status' => 'success','result'   => $result], 200);
        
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

 public function submitlistOnWallMart(){
        // $payload = Arr::except($request->all(), ['_token','button']); 
            //  $payload['MPItem'][0]['Orderable']['sku']
        
        $number_Data=[
            'MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductHeight][measure]',
            'MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductLength][measure]',
            'MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWeight][measure]',
            'MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWidth][measure]',
            'MPItem[0][Visible][Pro Audio Speaker Stands][countPerPack]',
            'MPItem[0][Visible][Pro Audio Speaker Stands][netContent][productNetContentMeasure]',
            'MPItem[0][Orderable][price]',
            'MPItem[0][Orderable][ShippingWeight]'
        ];
foreach ($number_Data as $flatKey) {
    $keys = preg_split('/\]\[|\[|\]/', $flatKey, -1, PREG_SPLIT_NO_EMPTY);
    $ref = &$payload;

    foreach ($keys as $key) {
        if (!isset($ref[$key])) {
            continue 2; // Skip if path is broken
        }
        $ref = &$ref[$key];
    }

    if (is_numeric($ref)) {
        $ref += 0; // Cast to number
    }
}

// dd($payload);

        $result = (new WalmartService())->submitFeed($payload);
        if($result){
        // CREATE A ENTRY FOR AMAZON LISTING STATUS  
        $listingStatus = new MarketplaceListingStatus();
        $listingStatus->create([
        'marketplace'   => 'Wallmart',
        'sku'           => $sku,
        'status'        => 'Submitted',
        'submissionId'  => $result['feedId'],
        'issues'        => null,
        'payload_data'  => json_encode($payload ?? [], JSON_UNESCAPED_UNICODE)
        ]);
        // CREATE A ENTRY FOR AMAZON LISTING STATUS
        }
        return $result;
    }


    public function createSchemaForm($schema){
        $schema='';
      // Normalize category name for form input compatibility
    $category = 'Pro Audio Speaker Stands';
    $normalizedCategory = str_replace(' ', '_', strtolower($category)); // pro_audio_speaker_stands

    // Extract schema + required fields
    $visibleSchema = $schema['schema']['properties']['MPItem']['items']['properties']['Visible']['properties'][$category]['properties'];
    $visibleRequired = $schema['schema']['properties']['MPItem']['items']['properties']['Visible']['properties'][$category]['required'] ?? [];

    $orderableSchema = $schema['schema']['properties']['MPItem']['items']['properties']['Orderable']['properties'];
    $orderableRequired = $schema['schema']['properties']['MPItem']['items']['properties']['Orderable']['required'] ?? [];

    $tradeItemSchema = $schema['schema']['properties']['MPItem']['items']['properties']['TradeItem']['properties'];
    $tradeItemRequired = $schema['schema']['properties']['MPItem']['items']['properties']['TradeItem']['required'] ?? [];

    // Build HTML
    $visibleHtml = $builder->buildGroup($visibleSchema, $visibleRequired, "visible[{$normalizedCategory}]", 'Visible: Pro Audio Speaker Stands');
    $orderableHtml = $builder->buildGroup($orderableSchema, $orderableRequired, 'orderable', 'Orderable');
    $tradeItemHtml = $builder->buildGroup($tradeItemSchema, $tradeItemRequired, 'trade_item', 'TradeItem');

    return view('product.form', compact('visibleHtml', 'orderableHtml', 'tradeItemHtml'));
    }






    public function create2(){
     
        $productType='Speaker Stand';
        $productType = (new WalmartService())->GetItemAssociations('SS HD 2PK 3FT BLK BAG');
        dd($productType);
        
        $productType='animal_food';
        $productType = (new WalmartService())->getProductTypeSchema($productType);        
        dd($productType);
    }
    public function create1(){
$payload = [
    "MPItemFeedHeader" => [
        "version" => "4.4", // ✅ latest spec version
        "locale"  => "en",
    ],
    "MPItem" => [[
        "sku" => "TEST-SKU-123",
        "ProductType" => "SHOES",
        "productIdentifiers" => [
            "productIdType" => "UPC",
            "productId"     => "123456789012",
        ],
        "ProductName"       => "Running Shoes for Men",
        "ShortDescription"  => "Lightweight running shoes",
        "MainImageUrl"      => "https://example.com/image.jpg",
        "Brand"             => "Test Brand",
        "Price"             => 59.99,
        "ProductTaxCode"    => "2038710",
        "ShippingWeight"    => [
            "value" => 1,
            "unit"  => "LB"
        ]
    ]]
];


// $keyword='HomeDecor';
        $productType = (new WalmartService())->submitProductFeed($payload);        
        $feedid=json_decode($productType,true)['feedId'];
        if($feedid){
            $status = (new WalmartService())->checkFeedStatus($feedid);        
            dd($status);
        }
        // CoreComponentRepository::initializeCache();
        // $token = (new WalmartService())->getAccessToken();        
        // return view('backend.product.products.Wallmart.create',compact('token'));
    }

    public function getProductType(Request $request){
        $keyword=$request->keyword;
        $productType = (new WalmartService())->searchProductType($keyword);        
        dd($productType);
    }

public function createToken(){        
        $token = (new WalmartService())->getAccessToken();
        dd($token);        
           return view('backend.product.products.Wallmart.create');
    }


}
