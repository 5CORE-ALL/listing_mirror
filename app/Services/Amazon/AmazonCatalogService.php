<?php 

namespace App\Services\Amazon;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class AmazonCatalogService
{
    protected $client;
    protected $accessToken;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'http://sellingpartnerapi-na.amazon.com',
            'verify'   => false
        ]);
        $this->accessToken = $this->getAccessToken(); // Use your token refresh logic
    }

public function searchCatalogByKeyword(string $keyword, int $limit = 5): array
{
    $token = $this->getAccessToken();

    $response = Http::withToken($token)
        ->acceptJson()
        ->get('https://sellingpartnerapi-na.amazon.com/catalog/2022-04-01/items', [
            'keywords' => $keyword,
            'marketplaceIds' => 'ATVPDKIKX0DER',
            'limit' => $limit
        ]);

    if ($response->successful()) {
        return $response->json('items') ?? [];
    }

    // Optional: log or throw for diagnostics
    \Log::error('Amazon Catalog Search failed', [
        'status' => $response->status(),
        'body' => $response->body()
    ]);

    return [];
}

    public function getProductTypeSchema(string $productType): array
    {
        $response = $this->client->get("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes/{$productType}", [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Accept' => 'application/json',
            ],
            'query' => [
                'marketplaceIds' => 'ATVPDKIKX0DER'
            ]
        ]);

        return json_decode($response->getBody(), true);
    }

    public function generateDefaultPayload(array $schema): array
    {
        $defaults = [];

        foreach ($schema['properties'] ?? [] as $key => $prop) {
            if (isset($prop['default'])) {
                $defaults[$key] = $prop['default'];
            } elseif ($prop['type'] === 'string') {
                $defaults[$key] = '';
            } elseif (in_array($prop['type'], ['number', 'integer'])) {
                $defaults[$key] = 0;
            } elseif ($prop['type'] === 'boolean') {
                $defaults[$key] = false;
            } elseif ($prop['type'] === 'array') {
                $defaults[$key] = [];
            } elseif ($prop['type'] === 'object') {
                $defaults[$key] = new \stdClass();
            }
        }

        return $defaults;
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
     
        $data = $response->json();
        return $data['access_token'];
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

}