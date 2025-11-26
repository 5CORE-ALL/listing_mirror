<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplace;
use App\Models\ListingMarketplaceCredentials;
use App\Models\ListingMarketplaceFieldmaster;
use App\Models\ListingMarketplaceSchema;
use App\Models\Upload;
use Aws\Credentials\Credentials;
use Carbon\Carbon;
use CoreComponentRepository;
use HighsideLabs\LaravelSpApi\SellingPartnerApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Log;
use Psr\Http\Message\RequestInterface;
use SellingPartnerApi\Api\SellersV1Api as SellersApi;
use SellingPartnerApi\ApiException;
use SellingPartnerApi\Enums\Endpoint;

use App\Http\Resources\V2\UploadedFileCollection;
use App\Models\MarketplaceSchema;
use Response;
use Auth;
use Storage;
use Image;

use Illuminate\Support\Facades\Validator as formValidator;
use App\Services\Amazon\AmazonProductService;
use App\Services\Amazon\SchemaValidatorService;
use JsonSchema\SchemaStorage;
use JsonSchema\Constraints\Factory;
use JsonSchema\Constraints\Constraint;
use JsonSchema\Validator;
use Illuminate\Support\Arr;




class AmazonListingProductController extends Controller
{

    private $accessKeyId;
    private $secretAccessKey;
    private $refreshToken;
    private $clientId;
    private $clientSecret;
    private $sellerId;
    public $csvData;
    private $summary;

    public function __construct()
    {
        $this->accessKeyId = env('SPAPI_LWA_CLIENT_ID');
        $this->secretAccessKey = env('SPAPI_LWA_CLIENT_SECRET');
        $this->refreshToken = env('SPAPI_LWA_REFRESH_TOKEN');
        $this->clientId = env('SPAPI_LWA_CLIENT_ID');
        $this->clientSecret = env('SPAPI_LWA_CLIENT_SECRET');
        $this->sellerId = env('SPAPI_LWA_SELLER_ID');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $col_name = null;
        $query = null;
        $sort_search = null;
        $schemas = ListingMarketplaceSchema::where('status', 1);
        if ($request->search != null) {
            $sort_search = $request->search;
            $schemas = $schemas
                ->where('name', 'like', '%' . $sort_search . '%');
        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $schemas = $schemas->orderBy($col_name, $query);
            // $sort_type = $request->type;
        }

        $schemas = $schemas->orderBy('created_at', 'desc')->paginate(15);
        return view('backend.listings.marketplace_schema.index', compact('schemas', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        return view('backend.listings.amazon.create', compact('marketplaces'));
    }


    public function createcsv()
    {
        CoreComponentRepository::initializeCache();
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        return view('backend.listings.amazon.createcsv', compact('marketplaces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function getAccessToken(): string
    {
        $url = 'https://api.amazon.com/auth/o2/token';
        $response = Http::withoutVerifying()->asForm()->post($url, [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refreshToken,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);
        // $response = Http::asForm()->post($url, [
        //     'grant_type' => 'refresh_token',
        //     'refresh_token' => $this->refreshToken,
        //     'client_id' => $this->clientId,
        //     'client_secret' => $this->clientSecret,
        // ]);

        $data = $response->json();
        return $data['access_token'];
    }

    public function searchCatalogbyKeywords()
    {
        $endpoint = '/catalog/2020-09-01/items';
        $params = [
            'marketplaceIds' => 'ATVPDKIKX0DER,A2EUQ1WTGCTBG2', // ✅ Must be plural and comma-separated string
            'keywords' => 'chair',
            'includedData' => 'summaries',
            'pageSize' => 10
        ];
        return $this->makeApiRequest($endpoint, 'GET', $params);
    }

    public function searchProductTypebyItemName()
    {
        $endpoint = '/definitions/2020-09-01/productTypes/';
        $params = [
            'marketplaceIds' => 'ATVPDKIKX0DER,A2EUQ1WTGCTBG2',
            'keywords' => '',
            'itemName' => '',
            'locale' => '',
            'searchLocale' => '',
        ];
        return $this->makeApiRequest($endpoint, 'GET', $params);
    }

    public function callProductTypeDefinitiongetJSONSchema()
    {
        $endpoint = '/definitions/2020-09-01/productTypes/:productType?';
        $params = [
            'sellerId' => 'BestSellerStore', // Example ASIN, replace with your own
            'marketplaceIds' => 'ATVPDKIKX0DER', // Example marketplace ID
            'requirements' => 'LISTING',
            'requirementsEnforced' => 'ENFORCED',
            'productTypeVersion' => 'LATEST',
            'locale' => 'DEFAULT',
        ];
        return $this->makeApiRequest($endpoint, 'GET', $params);
    }

    public function putListingItemValidationPreviewValidateErrors()
    {
        $sellerId = 'YOUR_SELLER_ID'; // Replace with actual seller ID
        $sku = 'YOUR_SKU';            // Replace with actual SKU

        $endpoint = "listings/2021-08-01/items/{$sellerId}/{$sku}";
        $params = [
            'marketplaceIds' => 'ATVPDKIKX0DER',
            'issueLocale' => 'en_US',
        ];

        $body = [
            "productType" => "ANIMAL_HARNESS",
            "attributes" => [
                "item_name" => [
                    ["value" => "Front Dog Harness test", "language_tag" => "en_US"]
                ],
                "brand" => [
                    ["value" => "GENERIC", "language_tag" => "en_US"]
                ],
                "supplier_declared_has_product_identifier_exemption" => [
                    ["value" => true]
                ],
                "item_type_keyword" => [
                    ["value" => "dog-harness"]
                ],
                "model_number" => [
                    ["value" => "BBS-1"]
                ],
                "model_name" => [
                    ["value" => "Front buckle", "language_tag" => "en_US"]
                ],
                "manufacturer" => [
                    ["value" => "Test", "language_tag" => "en_US"]
                ],
                "fulfillment_availability" => [
                    ["fulfillment_channel_code" => "DEFAULT", "is_inventory_available" => true]
                ],
                "condition_type" => [
                    ["value" => "used_acceptable"]
                ],
                "list_price" => [
                    ["value" => 20.99, "currency" => "USD"]
                ],
                "merchant_shipping_group" => [
                    ["value" => "legacy-template-id"]
                ],
                "product_description" => [
                    ["value" => "The updated Front Harness is a padded dog harness designed for walks, adventures, and everything in between.", "language_tag" => "en_US"]
                ],
                "bullet_point" => [
                    ["value" => "Pull On type", "language_tag" => "en_US"]
                ],
                "color" => [
                    ["value" => "Blue", "language_tag" => "en_US"]
                ],
                "care_instructions" => [
                    ["value" => "Machine Wash", "language_tag" => "en_US"]
                ],
                "unit_count" => [
                    [
                        "value" => 1,
                        "type" => [
                            "value" => "Count",
                            "language_tag" => "en_US"
                        ]
                    ]
                ],
                "included_components" => [
                    ["value" => "1", "language_tag" => "en_US"]
                ],
                "specific_uses_for_product" => [
                    ["value" => "Behavior", "language_tag" => "en_US"]
                ],
                "closure" => [
                    [
                        "marketplace_id" => "ATVPDKIKX0DER",
                        "type" => [
                            ["value" => "Double Ring", "language_tag" => "en_US"]
                        ]
                    ]
                ],
                "country_of_origin" => [
                    ["value" => "US"]
                ],
                "supplier_declared_dg_hz_regulation" => [
                    ["value" => "not_applicable"]
                ],
                "directions" => [
                    ["value" => "Test", "language_tag" => "en_US"]
                ]
            ],
            "requirements" => "LISTING"
        ];

        $raw = json_encode($body);

        return $this->makeApiRequest($endpoint, 'PUT', $params, $raw);
    }


    private function makeApiRequest(string $endpoint, bool $isexternal = false, string $method = 'GET', array $params = [], array $payload = [], bool $useSandbox = false)
    {
        $token = $this->getAccessToken();
        $baseUrl = $useSandbox
            ? 'https://sandbox.sellingpartnerapi-na.amazon.com'
            : 'https://sellingpartnerapi-na.amazon.com';

        $url = $isexternal ? "{$endpoint}" : "{$baseUrl}{$endpoint}";
        $query = http_build_query($params);

        try {
            $client = Http::withoutVerifying()->withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'x-amz-access-token' => $token,
            ]);

            $fullUrl = $query ? "{$url}?{$query}" : $url;

            $response = match (strtoupper($method)) {
                'POST' => $client->post($fullUrl, $payload),
                'PUT'  => $client->put($fullUrl, $payload),
                'DELETE' => $client->delete($fullUrl, $payload),
                default => $client->get($fullUrl, $params),
            };

            // Debug output
            // dd(response()->json([
            //     'status' => $response->status(),
            //     'successful' => $response->successful(),
            //     'response_body' => $response->json() ?? $response->body(),
            //     'request_data' => $payload ?: $params,
            //     'headers_sent' => $response->transferStats->getRequest()->getHeaders(),
            //     'sandbox' => $useSandbox,
            // ]));

            return $response->json();
        } catch (\Exception $e) {
            Log::error("SP-API Request Error [{$method} {$endpoint}]: " . $e->getMessage());
            return null;
        }
    }


    public function getProducts()
    {
        $endpoint = '/catalog/v0/items'; // Example endpoint for catalog
        $params = [
            'asin' => 'B07JGTVTWN', // Example ASIN, replace with your own
            'marketplaceId' => 'ATVPDKIKX0DER', // Example marketplace ID
        ];
        return $this->makeApiRequest($endpoint, 'GET', $params);
    }


    public function store(Request $request)
    {
        // $schema=$this->getSchema(); //working 1
        // dd($schema);

        // $catalog=$this->putlistingitemValidationPreviewValidateErrors();
        echo ('=======================================');
        $catalog = $this->putlistingitemValidationPreviewValidateErrors();
        // dd($catalog);
        // $products=$this->getProducts();
        // $productbyItemNAme=$this->searchProductTypebyItemName();
        // dd($productbyItemNAme);
        // add listing test//

        // add listing test//
    }


    public function createFeedDocument()
    {
        return $this->makeApiRequest('/feeds/2021-06-30/documents', false, 'POST', [], ['contentType' => 'application/json; charset=UTF-8'], false);
    }

    public function uploadFeedContent(array $feedDocument, bool $jsonContent=false,string $contentType,?string $csvData)
    {
        $productPayload = '{
    "header": {
        "sellerId": "' . env('SPAPI_LWA_SELLER_ID') . '",
        "version": "2.0",
        "issueLocale": "en_US",
        "report": {
            "includedData": [
                "issues"
            ],
            "apiVersion": "2021-08-01"
        }
    },
    "messages": [
        {
            "messageId": 1,
            "sku": "DogHarnessTest",
            "operationType": "CREATE",
            "productType": "ANIMAL_HARNESS",
            "requirements": "LISTING",
            "attributes": {
                "item_name": [
                    {
                        "value": "Front Dog Harness",
                        "language_tag": "en_US",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "brand": [
                    {
                        "value": "GENERIC",
                        "language_tag": "en_US",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "product_description": [
                    {
                        "value": "Padded harness for dogs, ideal for daily walks.",
                        "language_tag": "en_US",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "manufacturer": [
                    {
                        "value": "Test Manufacturer",
                        "language_tag": "en_US",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "list_price": [
                    {
                        "value": 20.99,
                        "currency": "USD",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "condition_type": [
                    {
                        "value": "new_new",
                        "marketplace_id": "' . env('SPAPI_LWA_MARKETPLACE_ID') . '"
                    }
                ],
                "fulfillment_availability": [
                    {
                        "fulfillment_channel_code": "DEFAULT",
                        "is_inventory_available": true
                    }
                ]
            }
        }
    ]
}';

        if($contentType=="application/json; charset=UTF-8"){
            $jsonPayload = json_encode($productPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $Payload=$jsonPayload;
        }else if($contentType=="text/csv; charset=UTF-8"){$Payload=file_get_contents($csvData);}

        return $response = Http::withoutVerifying()->withHeaders([
            'Content-Type' => $contentType,
        ])->put($feedDocument['url'], $Payload);
    }

    public function createFeed(string $feedType,string $documentId,)
    {
        return $this->makeApiRequest(
            '/feeds/2021-06-30/feeds',
            false,
            'POST',
            [],
            [
                'feedType' => $feedType,
                'marketplaceIds' => [env('SPAPI_LWA_MARKETPLACE_ID')],
                'inputFeedDocumentId' => $documentId,
                'feedOptions' => []
            ],
            false
        );
    }

    public function getFeed(string $feedId)
    {
        return $this->makeApiRequest('/feeds/2021-06-30/feeds/'.$feedId, false, 'GET', [], [], false);
    }

    public function getFeedDocument($feedDocumentId)
    {
        return $this->makeApiRequest('/feeds/2021-06-30/documents/'.$feedDocumentId, false, 'GET', [], [], false);
    }


    public function bulkListing($contentType="application/json; charset=UTF-8", $csvData){

        $feedDocument = $this->createFeedDocument();
        // Upload feed content
        $uploadResponse = $this->uploadFeedContent($feedDocument,false,$contentType,$csvData);
        // Wait for upload to complete
        if($contentType=='application/json; charset=UTF-8'){
            $feedType='JSON_LISTINGS_FEED';
        }else if($contentType=='text/csv; charset=UTF-8'){
            $feedType='POST_PRODUCT_DATA';
        }
        $createFeed = $this->createFeed($feedType,$feedDocument['feedDocumentId']);
        $getFeed = $this->getFeed($createFeed['feedId']);
        $maxRetries = 10;$retryCount = 0;
        while ($getFeed['processingStatus'] !== 'DONE' && $retryCount < $maxRetries) {
            sleep(60); // Wait before retrying
            $getFeed = $this->getFeed($getFeed['feedId']); // Refresh feed status
            $retryCount++;
        }
        if ($getFeed['processingStatus'] === 'DONE') {
            $getFeedDocument = $this->getFeedDocument($getFeed['resultFeedDocumentId']);
        } else {
            // Handle timeout or failure gracefully
            throw new \Exception("Feed processing not completed after {$maxRetries} retries.");
        }
        return $getFeedDocument;
    }

public function storecsv(Request $request)
{
    $csvData='';
    $uploadType=$request->uploadType;
    if($uploadType=='json'){
        $CType='application/json; charset=UTF-8';
    }
    else{
        $CType='text/csv; charset=UTF-8';
        $file = $request->file('csvfile');
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $storedFilename = $filename . '_' . time() . '.' . $extension;
        $path = $file->storeAs('AmazonListingUploads', $storedFilename, 'public');
        $filePath = storage_path('app/public/' . $path);
        $fileUrl=asset('storage/'.$path);
        // read csv data
        $csvData=$filePath;
    }
    $response=$this->bulkListing($CType,$csvData);
    dd($response);
}


public function getProductType(){ return view('backend.listings.amazon.getProductType'); }

public function getProductTypeDefinitiongetJSONSchema(Request $request)
    {
        $endpoint = '/definitions/2020-09-01/productTypes/'.$request->productType.'?';
        $params = [
            'sellerId' => env('SPAPI_LWA_SELLER_ID'),
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'requirements' => 'LISTING',
            'requirementsEnforced' => 'ENFORCED',
            'productTypeVersion' => 'LATEST',
            'locale' => 'DEFAULT',
        ];
        $productType=$request->productType;
        $schema=$this->makeApiRequest($endpoint,false,'GET', $params,[],false);
        $mschema = new MarketplaceSchema;
        $mschema->marketplace='Amazon';
        $mschema->schema=json_encode($schema);
        $mschema->last_updated=Carbon::today();
        $mschema->status=1;
        $mschema->save();
        $apiStatus=$this->makeApiRequest($endpoint,false,'GET', $params,[],false);
            return redirect()->route('amazon.createcsv')->with(['schema' => $schema,'productType' => $productType]);
    }

public function uploadProductCSV(Request $request)
{
    $file = $request->file('csvfile');
    $rows = array_map('str_getcsv', file($file));
    $headers = array_map('trim', $rows[0]);
    $dataRows = array_slice($rows, 1);
}

public function getallproductTypes(Request $request)
{
    $endpoint = '/definitions/2020-09-01/productTypes';
    $params = ['marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),];
    $productTypes=$this->makeApiRequest($endpoint,false,'GET', $params,[],false);
    dd($productTypes);
}


 public function findKeyword(Request $request)
{
    $keyword = $request->input('keyword');
    $amazon = new AmazonProductService();
    $productTypesResponse = $amazon->getProductTypeByKeyword($keyword);
    $catalog = $amazon->getCatalogByKeyword($keyword);
    $summary = $catalog['summaries'][0] ?? [];
    // dd($catalog);
    
//     $payload = [
//     'asin' => $catalogItem['asin'] ?? '',
//     'item_name' => $Catalogsummary ['itemName'] ?? '',
//     'brand' => $Catalogsummary ['brand'] ?? '',
//     'manufacturer' => $Catalogsummary ['manufacturer'] ?? '',
//     'model_number' => $Catalogsummary ['modelNumber'] ?? '',
//     'part_number' => $Catalogsummary ['partNumber'] ?? '',
//     'color' => $Catalogsummary ['color'] ?? '',
//     'size' => $Catalogsummary ['size'] ?? '',
//     'package_quantity' => $Catalogsummary ['packageQuantity'] ?? 1,
//     'browse_classification' => $Catalogsummary ['browseClassification']['displayName'] ?? '',
//     'website_display_group' => $Catalogsummary ['websiteDisplayGroupName'] ?? '',
// ];


    $options = [];

    foreach ($productTypesResponse['productTypes'] ?? [] as $type) {
        if (isset($type['name'], $type['displayName'])) {
            $options[] = [
                'value' => $type['name'],
                'label' => $type['displayName']
            ];
        }
    }

    return response()->json([
        'status' => 'success',
        'options' => $options
    ]);
}

public function getSchemabyProductType(Request $request)
{
    $productType = $request->input('productType');
    $amazon = new AmazonProductService();   
$schemaJson = $productType ? $amazon->getschemaByProductType($productType) : null;
$properties = $schemaJson['properties'] ?? [];

// Merge required attributes
$topLevelRequired = $schemaJson['required'] ?? [];
$allOfRequired = collect($schemaJson['allOf'] ?? [])
    ->flatMap(fn($block) => $block['required'] ?? [])
    ->toArray();

$mergedRequired = array_unique(array_merge($topLevelRequired, $allOfRequired));
$payload = [];

// 🔧 Helper: Extract valid value from schema
function extractValidValue(array $valueSchema, string $attributeName): mixed {
    if (isset($valueSchema['enum'])) {
        foreach ($valueSchema['enum'] as $enumValue) {
            if (strtolower($enumValue) === 'not_applicable') {
                return 'not_applicable';
            }
        }
        return $valueSchema['enum'][0];
    }

    if (isset($valueSchema['anyOf'])) {
        foreach ($valueSchema['anyOf'] as $option) {
            if (isset($option['enum'])) {
                foreach ($option['enum'] as $enumValue) {
                    if (strtolower($enumValue) === 'not_applicable') {
                        return 'not_applicable';
                    }
                }
                return $option['enum'][0];
            }
        }
    }

    if (isset($valueSchema['examples'][0]) && $valueSchema['examples'][0] !== '(Going to be a string)') {
        return $valueSchema['examples'][0];
    }

    return "{$attributeName}_value";
}

// 🔧 Build attribute from schema
function buildOfferAttribute($attributeName, $schemaDef) {
    $attribute = [];

    $selectors = $schemaDef['selectors'] ?? [];
    $itemsDef = $schemaDef['items']['properties'] ?? [];

    foreach ($itemsDef as $key => $def) {
        if (isset($def['$ref'])) continue;

        $type = $def['type'] ?? 'string';
        $attribute[$key] = match ($type) {
            'string' => extractValidValue($def, $attributeName),
            'number' => 64.00,
            'integer' => 10,
            'boolean' => false,
            'array' => $def['enum'] ?? $def['examples'] ?? ['default'],
            default => "{$attributeName}_{$key}"
        };
    }

    if (in_array('marketplace_id', $selectors)) {
        $attribute['marketplace_id'] = env('SPAPI_LWA_MARKETPLACE_ID');
    }

    return [$attribute]; // wrap in array to match payload format
}

function buildAttributeFromSchema(string $attributeName, array $schemaDef): array {
    $itemsDef = $schemaDef['items']['properties'] ?? [];
    $requiredKeys = $schemaDef['items']['required'] ?? [];
    $selectors = $schemaDef['selectors'] ?? [];
    $attribute = [];

    foreach ($requiredKeys as $key) {
        $def = $itemsDef[$key] ?? [];
        if (isset($def['$ref'])) continue;

        if ($attributeName === 'item_package_dimensions' && in_array($key, ['length', 'width', 'height'])) {
            $unitDef = $itemsDef[$key]['properties']['unit'] ?? [];
            $unit = extractValidValue($unitDef, "{$attributeName}_{$key}_unit");
            $attribute[$key] = ['value' => 10.0, 'unit' => $unit];
            continue;
        }

        if ($attributeName === 'externally_assigned_product_identifier' && $key === 'value') {
            $attribute['type'] = $def['enum'][0] ?? 'UPC';
            $attribute['value'] = '8856789013';
            continue;
        }

        if ($attributeName === 'ghs' && $key === 'classification') {
            $attribute[$key] = $def['enum'] ?? $def['examples'] ?? ['not_applicable'];
            continue;
        }

        $type = $def['type'] ?? 'string';
        $attribute[$key] = match ($type) {
            'string' => extractValidValue($def, $attributeName),
            'number' => 1.0,
            'boolean' => false,
            'array' => $def['enum'] ?? $def['examples'] ?? ['default'],
            default => "{$attributeName}_{$key}"
        };
    }

    if (in_array('marketplace_id', $selectors)) {
        $attribute['marketplace_id'] = env('SPAPI_LWA_MARKETPLACE_ID');
    }
    if (in_array('language_tag', $selectors)) {
        $attribute['language_tag'] = 'en_US';
    }

    return $attribute;
}

// 🔧 Initial fill
foreach ($mergedRequired as $attributeName) {
    $schemaDef = $properties[$attributeName] ?? null;
    if (!$schemaDef || !isset($schemaDef['items']['properties'])) continue;
    $payload[$attributeName] = [buildAttributeFromSchema($attributeName, $schemaDef)];
}
$offerAttributes = ['listing_price', 'fulfillment_availability', 'quantity']; // or dynamically detect from schema

foreach ($offerAttributes as $attributeName) {
    $schemaDef = $properties[$attributeName] ?? null;
    if (!$schemaDef || !isset($schemaDef['items']['properties'])) continue;

    $payload[$attributeName] = buildOfferAttribute($attributeName, $schemaDef);
}


// 🧪 Validate
$validator = new Validator();
$payloadStd = json_decode(json_encode($payload));
$validator->validate($payloadStd, $schemaJson, Constraint::CHECK_MODE_APPLY_DEFAULTS);

// 📦 Wrap final payload
$finalPayload = [
    // 'productType' => $productType,
    'attributes' => $payload,
    // 'requirements' => 'LISTING_OFFER_ONLY'
];

// 📤 First preview + draft push
$response = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $payload);
// $response1 = $amazon->itempushAsDraft('TOPLQ0936', $productType, $finalPayload);

$issues = array_merge($response['issues'] ?? [], $response1['issues'] ?? []);

// 🩹 Patch from issues
foreach ($issues as $issue) {
    foreach ($issue['attributeNames'] as $attributeName) {
        $schemaDef = $properties[$attributeName] ?? null;
        if (!$schemaDef || !isset($schemaDef['items']['properties'])) continue;
        $payload[$attributeName] = [buildAttributeFromSchema($attributeName, $schemaDef)];
    }
}


$formFields = [];
foreach ($payload as $attribute => $entries) {
    foreach ($entries as $index => $entry) {
        foreach ($entry as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $subKey => $subVal) {
                    if (in_array($subKey, ['marketplace_id', 'language_tag'])) continue; // 🔒 Hide nested keys

                    $formFields[] = [
                        'name'  => "{$attribute}[{$index}][{$key}][{$subKey}]",
                        'label' => ucfirst(str_replace('_', ' ', "{$attribute} {$key} {$subKey}")),
                        'value' => $subVal,
                    ];
                }
            } else {
                if (in_array($key, ['marketplace_id', 'language_tag'])) continue; // 🔒 Hide top-level keys

                $formFields[] = [
                    'name'  => "{$attribute}[{$index}][{$key}]",
                    'label' => ucfirst(str_replace('_', ' ', "{$attribute} {$key}")),
                    'value' => $value,
                ];
            }
        }
    }
}

     return response()->json([
    'status' => 'success',
    'payload' => $payload, 
    'formdata' => $formFields,    
    'schema' => $schemaJson 
]);

}

public function amazonsubmitDraft(Request $request){
    $amazon = new AmazonProductService();   
$sku=$request->sku[0]['value'];
$productType=$request->product_type;
    // $flatInput = $request->all()->exclude('sku','product_type'); // Laravel auto-parses nested names
    $flatInput = Arr::except($request->all(), ['sku', 'product_type','_token','button']);
    $payload = [];

 foreach ($flatInput as $attribute => $entries) {
        // Ensure it's an array of entries
        if (is_array($entries)) {
            foreach ($entries as $index => $entry) {
                foreach ($entry as $key => $value) {
                    // Handle deeply nested values like dimensions
                    if (is_array($value)) {
                        foreach ($value as $subKey => $subVal) {
                            $payload[$attribute][$index][$key][$subKey] = $subVal;
                        }
                    } else {
                        $payload[$attribute][$index][$key] = $value;
                    }
                }
            }
        }
    }

    $response = $amazon->itempushAsDraft($sku,$productType , $payload);

    // CREATE A ENTRY FOR AMAZON LISTING STATUS  
    $listingStatus = new MarketplaceListingStatus();
    $listingStatus->create([
        'marketplace'    => 'Amazon',
        'sku'            => $sku,
        'status'         => $response['status'],    
        'submissionId'   => $response['submissionId'],
        'issues'         => json_encode($response['issues']), 
    ]);
    // CREATE A ENTRY FOR AMAZON LISTING STATUS
    return response()->json($response);
}

function buildAttributeFromSchema(string $attributeName, array $schemaDef): array {
    $itemsDef = $schemaDef['items']['properties'] ?? [];
    $requiredKeys = $schemaDef['items']['required'] ?? [];
    $selectors = $schemaDef['selectors'] ?? [];
    $attribute = [];

    foreach ($requiredKeys as $key) {
        $def = $itemsDef[$key] ?? [];

        // Skip $ref
        if (isset($def['$ref'])) continue;

        // Prefer "not_applicable" if in enum
        if (isset($def['enum'])) {
            foreach ($def['enum'] as $enumValue) {
                if (strtolower($enumValue) === 'not_applicable') {
                    $attribute[$key] = 'not_applicable';
                    continue 2;
                }
            }
            $attribute[$key] = $def['enum'][0];
            continue;
        }

        // Check anyOf for enum
        if (isset($def['anyOf'])) {
            foreach ($def['anyOf'] as $option) {
                if (isset($option['enum'])) {
                    foreach ($option['enum'] as $enumValue) {
                        if (strtolower($enumValue) === 'not_applicable') {
                            $attribute[$key] = 'not_applicable';
                            continue 3;
                        }
                    }
                    $attribute[$key] = $option['enum'][0];
                    continue 2;
                }
            }
        }

        // Use example if valid
        if (isset($def['examples'][0]) && $def['examples'][0] !== '(Going to be a string)') {
            $attribute[$key] = $def['examples'][0];
            continue;
        }

        // Fallback by type
        $type = $def['type'] ?? 'string';
        $attribute[$key] = match ($type) {
            'string' => "{$attributeName}_{$key}",
            'number' => 1.0,
            'boolean' => false,
            default => "{$attributeName}_{$key}"
        };
    }

    // Add selectors
    if (in_array('marketplace_id', $selectors)) {
        $attribute['marketplace_id'] = env('SPAPI_LWA_MARKETPLACE_ID');
    }
    if (in_array('language_tag', $selectors)) {
        $attribute['language_tag'] = 'en_US';
    }

    return $attribute;
}


function extractValidValue(array $valueSchema, string $attributeName): mixed {
    // Prefer "not_applicable" if present
    if (isset($valueSchema['enum']) && is_array($valueSchema['enum'])) {
        foreach ($valueSchema['enum'] as $enumValue) {
            if (strtolower($enumValue) === 'not_applicable') {
                return 'not_applicable';
            }
        }
        return $valueSchema['enum'][0]; // fallback to first enum
    }

    // Check anyOf for enum
    if (isset($valueSchema['anyOf'])) {
        foreach ($valueSchema['anyOf'] as $option) {
            if (isset($option['enum']) && is_array($option['enum'])) {
                foreach ($option['enum'] as $enumValue) {
                    if (strtolower($enumValue) === 'not_applicable') {
                        return 'not_applicable';
                    }
                }
                return $option['enum'][0];
            }
        }
    }

    // Use example only if it's not a placeholder
    if (isset($valueSchema['examples'][0]) && $valueSchema['examples'][0] !== '(Going to be a string)') {
        return $valueSchema['examples'][0];
    }

    // Fallback
    return "{$attributeName}_value";
}

function extractEnumOrExample(array $valueSchema, string $attributeName) {
    // Direct enum
    if (isset($valueSchema['enum'][0])) {
        return $valueSchema['enum'][0];
    }

    // Enum inside anyOf
    if (isset($valueSchema['anyOf'])) {
        foreach ($valueSchema['anyOf'] as $option) {
            if (isset($option['enum'][0])) {
                return $option['enum'][0];
            }
        }
    }

    // Fallback to example
    if (isset($valueSchema['examples'][0])) {
        return $valueSchema['examples'][0];
    }

    return "{$attributeName}_value";
}


public function validatePayload(array $payload, string $schemaPath): array
{
    $validator = new Validator();

    // Load schema from file
    $schemaJson = file_get_contents($schemaPath);
    $schemaData = json_decode($schemaJson);

    // Validate payload
    $result = $validator->validate(json_decode(json_encode($payload)), $schemaData);

    if ($result->isValid()) {
        return ['valid' => true, 'errors' => []];
    }

    $errors = [];
    foreach ($result->error()->subErrors() as $error) {
        $errors[] = [
            'message' => $error->message(),
            'path' => $error->dataPointer(),
            'keyword' => $error->keyword(),
        ];
    }

    return ['valid' => false, 'errors' => $errors];
}




}

