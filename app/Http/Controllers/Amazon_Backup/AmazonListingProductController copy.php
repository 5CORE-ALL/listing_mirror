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
use Response;
use Auth;
use Storage;
use Image;


use SellingPartnerApi\Seller\FeedsV20210630\Dto\CreateFeedDocumentSpecification;
use HighSideLabs\LaravelSpApi\SpApi;


class AmazonListingProductController extends Controller
{

    private $accessKeyId;
    private $secretAccessKey;
    private $refreshToken;
    private $clientId;
    private $clientSecret;
    private $sellerId;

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

  public function searchProductTypebyItemName(){
        $endpoint = '/definitions/2020-09-01/productTypes/';
        $params = [
            'marketplaceIds'=>'ATVPDKIKX0DER,A2EUQ1WTGCTBG2',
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
            'requirements'=>'LISTING',
            'requirementsEnforced'=>'ENFORCED',
            'productTypeVersion'=>'LATEST',
            'locale'=>'DEFAULT',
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


private function makeApiRequest($endpoint, $method = 'GET', $params = [], $raw = '')
{
    $token = $this->getAccessToken();
    $url="https://sellingpartnerapi-na.amazon.com{$endpoint}";
    $sandboxUrl = "https://sandbox.sellingpartnerapi-na.amazon.com{$endpoint}";
    $query = http_build_query($params);

    try {
        $client = Http::withoutVerifying()->withHeaders([
            'Authorization' => "Bearer {$token}",
            'x-amz-access-token' => $token,
            'x-amz-date' => Carbon::now()->format('Ymd\THis\Z'),
            'Content-Type' => 'application/json',
        ]);

        if (in_array(strtoupper($method), ['POST', 'PUT'])) {
            $response = $client->withBody($raw, 'application/json')->send($method, "{$url}?{$query}");
        } else {
            $response = $client->get($url, $params);
        }

        dd($response->json());
        return $response->json();

    } catch (\Exception $e) {
        Log::error('Error making SP API request: ' . $e->getMessage());
        return null;
    }
}


// private function makeApiRequest($endpoint, $method = 'GET', $params = [],$raw=[])
//     {
//         $token = $this->getAccessToken();
//         $url = "https://sandbox.sellingpartnerapi-na.amazon.com$endpoint";
//         // $url = "https://sellingpartnerapi-na.amazon.com$endpoint";

//         try {
//             $client = Http::withoutVerifying()->withHeaders([
//                 'Authorization' => "Bearer $token",
//                 'x-amz-access-token' => $token,
//                 'x-amz-date' => Carbon::now()->format('Ymd\THis\Z'),
//                 'Content-Type' => 'application/json',
//             ]);
//              if (in_array(strtoupper($method), ['POST', 'PUT'])) {
//             $response = $client->$method($url . '?' . http_build_query($params), $raw);
//         } else {
//             $response = $client->get($url, $params);
//         }

// dd($response->json());
//             return $response->json();
//         } catch (\Exception $e) {
//             Log::error('Error making SP API request: ' . $e->getMessage());
//             return null;
//         }
//     }







 public function getProducts()
    {
        $endpoint = '/catalog/v0/items'; // Example endpoint for catalog
        $params = [
            'asin' => 'B07JGTVTWN', // Example ASIN, replace with your own
            'marketplaceId' => 'ATVPDKIKX0DER', // Example marketplace ID
        ];
        return $this->makeApiRequest($endpoint, 'GET', $params);
    }





    public function store(Request $request){
        // $schema=$this->getSchema(); //working 1
        // dd($schema);

        // $catalog=$this->putlistingitemValidationPreviewValidateErrors();
        echo ('=======================================');
        $catalog=$this->putlistingitemValidationPreviewValidateErrors();
        // dd($catalog);
        // $products=$this->getProducts();
        // $productbyItemNAme=$this->searchProductTypebyItemName();
        // dd($productbyItemNAme);
        // add listing test//

        // add listing test//
    }


    public function createDocument()
    {
        $endpoint = '/catalog/v0/items';
        $sandboxUrl = '/feeds/2021-06-30/documents';

        $response = Http::withoutVerifying()->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'x-amz-access-token' => $this->getAccessToken(), // Your LWA access token
        ])->post($sandboxUrl, [
           'contentType' => 'application/json; charset=UTF-8'
        ]);

         dd(response()->json([
        'status' => $response->status(),
        'successful' => $response->successful(),
        'response_body' => $response->json() ?? $response->body(),
        'request_data' => ['contentType' => 'text/csv; charset=UTF-8'],
        'headers_sent' => $response->transferStats->getRequest()->getHeaders(),
        'sandbox' => true
    ]));

    }



    public function storecsv2(Request $request){
         if ($request->hasFile('csvfile')) {
                $upload = new Upload();
                $extension = strtolower($request->file('csvfile')->getClientOriginalExtension());

                if (isset($type[$extension])) {
                    $upload->file_original_name = null;
                    $arr = explode('.', $request->file('csvfile')->getClientOriginalName());
                    dd($arr);
                    for ($i = 0; $i < count($arr) - 1; $i++) {
                        if ($i == 0) {
                            $upload->file_original_name .= $arr[$i];
                        } else {
                            $upload->file_original_name .= "." . $arr[$i];
                        }
                    }

                    $path = $request->file('csvfile')->store('uploads/all', 'local');
                    $size = $request->file('csvfile')->getSize();

                    // Return MIME type ala mimetype extension
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);

                    // Get the MIME type of the file
                    $file_mime = finfo_file($finfo, base_path('public/') . $path);

                    if ($type[$extension] == 'image' && get_setting('disable_image_optimization') != 1) {
                        try {
                            $img = Image::make($request->file('csvfile')->getRealPath())->encode();
                            $height = $img->height();
                            $width = $img->width();
                            if ($width > $height && $width > 1500) {
                                $img->resize(1500, null, function ($constraint) {
                                    $constraint->aspectRatio();
                                });
                            } elseif ($height > 1500) {
                                $img->resize(null, 800, function ($constraint) {
                                    $constraint->aspectRatio();
                                });
                            }
                            $img->save(base_path('public/') . $path);
                            clearstatcache();
                            $size = $img->filesize();
                        } catch (\Exception $e) {
                            //dd($e);
                        }
                    }

                    if (env('FILESYSTEM_DRIVER') == 's3') {
                        Storage::disk('s3')->put(
                            $path,
                            file_get_contents(base_path('public/') . $path),
                            [
                                'visibility' => 'public',
                                'ContentType' =>  $extension == 'svg' ? 'image/svg+xml' : $file_mime
                            ]
                        );
                        if ($arr[0] != 'updates') {
                            unlink(base_path('public/') . $path);
                        }
                    }

                    $upload->extension = $extension;
                    $upload->file_name = $path;
                    $upload->user_id = Auth::user()->id;
                    $upload->type = $type[$upload->extension];
                    $upload->file_size = $size;
                    $upload->save();
                }
                return $this->success(translate('File has been inserted successfully'));
            }else{
                return $this->failed(translate("Upload file is missing"));
            }
    }

}

