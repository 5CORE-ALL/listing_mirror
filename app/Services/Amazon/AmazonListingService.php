<?php

namespace App\Services\Amazon;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Services\Amazon\Cache;
use Illuminate\Support\Str;
use App\Helpers\AmazonSchemaHelper;


class AmazonListingService
{
     protected AmazonSchemaHelper $schemaHelper;
    protected $channel;
    protected $marketplaceId;
    protected $sellerId;
    protected $accessToken;

    public function __construct($channel,AmazonSchemaHelper $schemaHelper)
    {
        $this->channel = $channel;
        $this->schemaHelper = $schemaHelper;
        $this->marketplaceId = config("channel.{$channel}.marketplace_id");
        $this->sellerId = config("channel.{$channel}.seller_id");
        $this->accessToken = config("channel.{$channel}.access_token", 'default_token');
    }

    public function createDraftListing(Product $product)
    {
        // GET SKU FROM DATABASE //        
        $stock = ProductStock::where('product_id', $product['id'])->first();
        if (!$stock || !$stock->sku) {
            Log::channel('amazon')->error('SKU missing for product', ['product_id' => $product['id'],'channel' => $this->channel]);
            return;
        }
        $sku = $stock->sku;        
        // GET SKU FROM DATABASE //

        // ACCESS TOKEN INITIALIZATION //        
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {Log::channel('amazon')->error('Access token retrieval failed', ['sku' => $sku, 'channel' => $this->channel,]);return;}        
        // ACCESS TOKEN INITIALIZATION //

        // GET PRODUCT CATEGORY FROM DATABASE // 
        $keyword = $this->getProductCategory($product);
        // GET PRODUCT CATEGORY FROM DATABASE // 

        // SEARCH CATALOG ITEM API TO VERIFY THAT PRODUCT DOES NOT ALREADY EXISTS//
                                // ## ## ## ## ## //
        // SEARCH CATALOG ITEM API TO VERIFY THAT PRODUCT DOES NOT ALREADY EXISTS//
         $rawPayload = app(AmazonPayloadComposer::class)->compose($product);


        // GET PRODUCT TYPE BY KEYWORD //
        $productType = $this->getProductTypeByKeyword($keyword);
        $productTypeName=$productType['productTypes'][0]['name'];
        
        // GET PRODUCT TYPE BY KEYWORD //
        $schema = app(SchemaFetcherService::class)->getSchema($productTypeName);
        // validate schema
         $validator = new SchemaValidatorService($productTypeName);
        $validationResult = $validator->validate($rawPayload);
        $mapper = new AmazonPayloadMapper($schema);
        $mappedPayload = $mapper->map($rawPayload);
        // dd([
        //     'sku' => $product->sku,
        //     'product_type' => $productTypeName,
        //     'status' => $validationResult['status'],
        //     'payload' => $mappedPayload,
        //     'diagnostics' => $validationResult['validationLog'],
        //     'missingAttributes' => $validationResult['missingAttributes']
        // ]);
        // validate schema

        // CALL PRODUCT TYPE DEFINITION TO GET JSON SCHEMA//

        $schema = $this->callProductTypeDefJSONSchema($productTypeName);        
        $schemaUrl=$schema['schema']['link']['resource'];
        // CALL PRODUCT TYPE DEFINITION TO GET JSON SCHEMA//

        // GET PRODUCT SCHEMA FROM URL //
        $schemaV1 = $this->getProductSchema($schemaUrl);        
        // dd($schemaV1);
        // GET PRODUCT SCHEMA FROM URL //

        // MAP FIELDS AND ATTRIBUTES //        
        $mappedData = $this->schemaHelper->mapToAmazonSchema($product, $schema,$schemaV1);        
        $payload=$mappedData;
        // dd($payload);
        // MAP FIELDS AND ATTRIBUTES //        
        // dd($payload);
        // LISTING ITEM VALIDATION PREVIEW TO VALIDATE ERRORS //
        // $validatePreview = $this->ItemValidationPreview($sku,$productTypeName,$payload);
        // if($validatePreview['issues']){
        //     $payload = $this->schemaHelper->addIssues($payload,$validatePreview['issues'],$schema);
        //     $validatePreview = $this->ItemValidationPreview($sku,$productTypeName,$payload);
        //     dd($validatePreview);
        // }
        // $test=$this->schemaHelper->ValidataData($payload,$schemaV1);
        // dd($test);
        // $result=$this->validateUntilSuccess($sku, $productTypeName, $payload,$schema, $maxRetries = 5);
        // dd($result);
        // LISTING ITEM VALIDATION PREVIEW TO VALIDATE ERRORS //

        // PUT LISTING ITEM TO CREATE NEW LISTING //
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'x-amz-access-token' => $accessToken,
            ])->withToken($accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->put("/listings/2021-08-01/items/{$this->sellerId}/{$sku}?marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&issueLocale=en_US", [
                'productType'    => $productType['productTypes'][0]['name'],
                'issueLocale' => 'en_US',
                'marketplaceIds' => [env('SPAPI_LWA_MARKETPLACE_ID')],
                'attributes'     => $payload,
                'listingStatus'  => 'LISTING_PRODUCT_ONLY',
            ]);

        if ($response->successful()) {
            Log::channel('amazon')->info('Draft listing created', [
                'sku'      => $sku,
                'channel'  => $this->channel,
                'response' => $response->json(),
            ]);
        } else {
            Log::channel('amazon')->error('Draft listing failed', [
                'sku'     => $sku,
                'channel' => $this->channel,
                'error'   => $response->body(),
            ]);
        }
        return $response->json();
        // PUT LISTING ITEM TO CREATE NEW LISTING //

        // GET LISTING ITEM TO REVIEW STATUS //
                // ## ## ## ## ## //
        // GET LISTING ITEM TO REVIEW STATUS //
    }


    public function validateUntilSuccess($sku, $productTypeName, $payload,  $schema, int $maxRetries = 5)
{
    $attempt = 0;

    do {
        $attempt++;

        // Run validation preview
        $validatePreview = $this->ItemValidationPreview($sku, $productTypeName, $payload);

        // If no issues, break the loop
        if (empty($validatePreview['issues'])) {
            break;
        }

        // Add missing attributes based on issues
        $payload = $this->schemaHelper->addIssues($payload, $validatePreview['issues'], $schema);

    } while ($attempt < $maxRetries);

    return $validatePreview;
}


    protected function getProductCategory(Product $product)
    {
        $category = Category::where('id', $product->category_id)->first();
        $categoryName = $category?->category_translations->first()?->name?? $category?->name?? 'generic';
        return $categoryName;
    }

    public function getAccessToken(): string
    {
        $url = 'https://api.amazon.com/auth/o2/token';
        $response = Http::withoutVerifying()->asForm()->post($url, [
            'grant_type' => 'refresh_token',
            'refresh_token' => env('SPAPI_LWA_REFRESH_TOKEN'),
            'client_id' => env('SPAPI_LWA_CLIENT_ID'),
            'client_secret' => env('SPAPI_LWA_CLIENT_SECRET'),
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

    private function makeApiRequest(string $endpoint, bool $isexternal = false, string $method = 'GET', array $params = [], array $payload = [], bool $useSandbox = false)
    {
        $token = $this->getAccessToken();
        $baseUrl = $useSandbox
            ? 'https://sandbox.sellingpartnerapi-na.amazon.com'
            : 'https://sellingpartnerapi-na.amazon.com';

        $url = $isexternal ? "{$endpoint}" : "{$baseUrl}{$endpoint}";
        $query = http_build_query($params);

        try {
            $client = Http::withoutVerifying()->withToken($token)
                ->withHeaders([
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


    protected function getallproductTypes()
    {
        $endpoint = '/definitions/2020-09-01/productTypes';
        $params = ['marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),];
        $productTypes = $this->makeApiRequest($endpoint, false, 'GET', $params, [], false);
        return $productTypes;
    }


    protected function getProductTypeByKeyword($keywords)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'keywords' => $keywords,
            'locale' => 'en_US'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes", true, 'GET', $params, [], false);
        return $productTypes;
    }

    protected function callProductTypeDefJSONSchema($productType)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'sellerId' => env('SPAPI_LWA_SELLER_ID'),
            // 'requirements' => 'LISTING',
            'requirements' => 'LISTING_PRODUCT_ONLY',
            // 'requirementsEnforced' => 'ENFORCED',
            'requirementsEnforced' => 'NOT_ENFORCED',            
            'productTypeVersion' => 'LATEST',
            'locale' => 'DEFAULT'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes/{$productType}", true, 'GET', $params, [], false);
        // $productTypes=$this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes?keywords={$productType}&marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&locale=en_US",true,'GET', $params,[],false);
        return $productTypes;
    }

    protected function getProductSchema($schemaUrl)
    {
        $response = Http::withoutVerifying()->acceptJson()->get($schemaUrl);
        if ($response->successful()) {return $response->json();}
        throw new \Exception("Failed to fetch product schema: " . $response->status() . " - " . $response->body());
    }


}
