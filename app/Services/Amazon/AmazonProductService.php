<?php

namespace App\Services\Amazon;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AmazonProductService
{
   protected $channel;
    protected $marketplaceId;
    protected $sellerId;
    protected $accessToken;


     public function __construct($channel='Amazon')
    {
        $this->clientId = env('SPAPI_LWA_CLIENT_ID');
        $this->clientSecret = env('SPAPI_LWA_CLIENT_SECRET');
        $this->refreshToken = env('SPAPI_LWA_REFRESH_TOKEN');
        $this->region = env('SPAPI_REGION', 'us-east-1');
        $this->marketplaceId = env('SPAPI_LWA_MARKETPLACE_ID');
        $this->awsAccessKey = env('AWS_ACCESS_KEY_ID');
        $this->awsSecretKey = env('AWS_SECRET_ACCESS_KEY');
        $this->endpoint = 'https://sellingpartnerapi-na.amazon.com';
        $this->sellerId=env('SPAPI_LWA_SELLER_ID');
    }


     private function getAccessToken()
{
    try {
        $response = Http::withoutVerifying()
            ->asForm()
            ->post('https://api.amazon.com/auth/o2/token', [
                'grant_type' => 'refresh_token',
                'refresh_token' => $this->refreshToken,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['access_token'];
        } else {
            Log::error('Amazon OAuth failed: ' . $response->body());
            return null;
        }
    } catch (\Exception $e) {
        Log::error('Amazon OAuth exception: ' . $e->getMessage());
        return null;
    }
}


     public function makeApiRequest(string $endpoint, bool $isexternal = false, string $method = 'GET', array $params = [], array $payload = [], bool $useSandbox = false)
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

            return $response->json();
        } catch (\Exception $e) {
            Log::error("SP-API Request Error [{$method} {$endpoint}]: " . $e->getMessage());
            return null;
        }
    }


      public function getProductTypeByName($name)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'itemName' => $name,
            'locale' => 'en_US'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes", true, 'GET', $params, [], false);
        return $productTypes;
    }

      public function getProductTypeByKeyword($keywords)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'keywords' => $keywords,
            'locale' => 'en_US'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes", true, 'GET', $params, [], false);
        return $productTypes;
    }

    public function getCatalogByKeyword($keywords)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'keywords' => $keywords,
            'locale' => 'en_US',
              'limit' => 1
        ];
        $catalog = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/catalog/2022-04-01/items", true, 'GET', $params, [], false);
        return $catalog['items'][0];
    }



         public function getschemaByProductType($productType){
            return $schema = app(SchemaFetcherService::class)->getSchema($productType);
         }



         public function fetchSchema($schemaUrl){
            return $schema = app(SchemaFetcherService::class)->fetchSchemaProduct($schemaUrl);
         }

         public function getexistingListing($sku){

                $accessToken = $this->getAccessToken();
                $sellerId = env('SPAPI_LWA_SELLER_ID');
                $marketplaceId = env('SPAPI_LWA_MARKETPLACE_ID');
                $includedData = 'issues,attributes,summaries';
                $query = http_build_query([
                'marketplaceIds' => $marketplaceId,
                'issueLocale' => 'en_US',
                'includedData' => $includedData,
                ]);
               $url = "/listings/2021-08-01/items/{$sellerId}/{$sku}?{$query}";
                $response = Http::withoutVerifying()
                    ->withToken($accessToken)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                        'x-amz-access-token' => $accessToken,
                    ])
                    ->baseUrl('https://sellingpartnerapi-na.amazon.com')
                    ->get($url);
                return $response->json();
            }


         public function ItemValidationPreviewDraft($sku, $productType, $attributes)
{

       $accessToken = $this->getAccessToken();
    $sellerId = env('SPAPI_LWA_SELLER_ID');
    $marketplaceId = env('SPAPI_LWA_MARKETPLACE_ID');

    $query = http_build_query([
        'marketplaceIds' => $marketplaceId,
        'mode' => 'VALIDATION_PREVIEW',
        'issueLocale' => 'en_US'
    ]);

    $attribute['productType']= $productType;
    $attribute['requirements']= "LISTING";


    $url = "/listings/2021-08-01/items/{$sellerId}/{$sku}?{$query}";
$response = Http::withoutVerifying()
    ->withToken($accessToken)
    ->withHeaders([
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
        'x-amz-access-token' => $accessToken,
    ])
    ->baseUrl('https://sellingpartnerapi-na.amazon.com')
    ->put($url, json_encode($attributes));


    return $response->json();
}
    public function ItemValidationPreview($sku, $productType, $payload)
    {
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'x-amz-access-token' => $accessToken,
            ])
            ->withToken($accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->put("/listings/2021-08-01/items/" . env('SPAPI_LWA_SELLER_ID') . "/{$sku}?marketplaceIds=" . env('SPAPI_LWA_MARKETPLACE_ID') . "&mode=VALIDATION_PREVIEW&issueLocale=en_US", [
                "productType" => $productType,
                "requirements" => "LISTING",
                "attributes" =>  $payload
            ]);
        return $response->json();
    }


      public function itempushAsDraft($sku, $productType, $payload)
    {

//      $payload['merchant_suggested_asin'] = [
//     [
//         'value' => 'DEMOSTART4',
//         'marketplace_id' => 'ATVPDKIKX0DER'
//     ]
// ];

// $payload['externally_assigned_product_identifier'] = [
//     [
//         'type' => 'UPC',
//         'value' => '123456789014',
//         'marketplace_id' => 'ATVPDKIKX0DER'
//     ]
// ];


        $accessToken = $this->getAccessToken();
           $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'x-amz-access-token' => $accessToken,
            ])->withToken($accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->put("/listings/2021-08-01/items/{$this->sellerId}/{$sku}?marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&issueLocale=en_US", [
                'productType'    => $productType,
                'issueLocale' => 'en_US',
                'marketplaceIds' => [env('SPAPI_LWA_MARKETPLACE_ID')],
                'attributes'     => $payload,
                "requirements" => "LISTING",
            ]);

        if ($response->successful()) {
            Log::channel('amazon')->info('Draft listing Status', [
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

    }



}
