<?php 

namespace App\Services\Amazon;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\ProductTypeSchema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Services\Amazon\Cache;
use Illuminate\Support\Str;
use App\Helpers\AmazonSchemaHelper;


class SchemaFetcherService
{
    public function getSchema(string $productType): array
    {
        $cached = ProductTypeSchema::where('product_type', $productType)->first();

        if ($cached) {
            return json_decode($cached, true);
        }
        $schema = $this->fetchFromAmazon($productType); // SP-API call
        $schemad= $this->getProductSchema($schema['schema']['link']['resource']);
        ProductTypeSchema::create([
            'product_type' => $productType,
            'schema_definition' => json_encode($schemad),
            'schema_master' => json_encode($schema)
        ]);

        return $schema;
    }

    protected function fetchFromAmazon(string $productType): array
    {
         $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'sellerId' => env('SPAPI_LWA_SELLER_ID'),
            'requirements' => 'LISTING',
            // 'requirements' => 'LISTING_PRODUCT_ONLY',
            'requirementsEnforced' => 'ENFORCED',
            // 'requirementsEnforced' => 'NOT_ENFORCED',            
            'productTypeVersion' => 'LATEST',
            'locale' => 'DEFAULT'
        ];
         
        $azService = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes/{$productType}", true, 'GET', $params, [], false);
        return $azService;
    }

    public function fetchSchemaProduct($schemaUrl){
        return $this->makeApiRequest($schemaUrl, true, 'GET', $params, [], false);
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

    protected function getProductSchema($schemaUrl)
    {
        $response = Http::withoutVerifying()->acceptJson()->get($schemaUrl);
        if ($response->successful()) {return $response->json();}
        throw new \Exception("Failed to fetch product schema: " . $response->status() . " - " . $response->body());
    }
}