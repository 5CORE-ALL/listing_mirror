<?php 
namespace App\Services\Wallmart;

use Illuminate\Support\Facades\Http;

class WalmartService
{
    protected $clientId;
    protected $clientSecret;
    protected $apiEndpoint;
    protected $marketplace;

    public function __construct()
    {
        $this->clientId = env('WALMART_CLIENT_ID');
        $this->clientSecret = env('WALMART_CLIENT_SECRET');
        $this->apiEndpoint = env('WALMART_API_ENDPOINT', 'https://marketplace.walmartapis.com/v3/token');
        $this->apiBaseEndpoint = env('WALMART_API_ENDPOINT');
        $this->marketplace = env('WALMART_MARKETPLACE');
    }

    public function getAccessToken()
    {
        $response = Http::withoutVerifying()->asForm()->withHeaders(['Accept' => 'application/json','WM_SVC.NAME'=>$this->marketplace,
        'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
        ])->
        post($this->apiEndpoint.'/v3/token', ['grant_type' => 'client_credentials']);

        if ($response->successful()) {
            return $response->json()['access_token'] ?? null;
        }        
        logger()->error('Walmart token fetch failed', ['response' => $response->body()]);
        return null;
    }

//     public function searchProductType($itemName)
// {
//     $response = Http::withoutVerifying()->withHeaders([
//         'WM_SEC.ACCESS_TOKEN' => $this->getAccessToken(),
//         'WM_SVC.NAME' => $this->marketplace,
//         'Accept' => 'application/json',
//     ])->get("https://marketplace.walmartapis.com/v3/items/productType?itemName={$itemName}");

//     return response()->json($response->json());
// }



//     public function getProductTypeSchema($productType)
//     {
//         $accessToken = $this->getAccessToken();
//         $response = Http::withoutVerifying()->withHeaders([
//         'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
//         'WM_SEC.ACCESS_TOKEN' => $accessToken,
//          'WM_SVC.NAME'         => $this->marketplace,
//         'Accept'        => 'application/json',             
//         ])->get("https://marketplace.walmartapis.com/v3/items/taxonomy?version=4.1&feedType=".$productType);

//         if ($response->failed()) {
//             return ['error' => true, 'message' => $response->body(),];
//         }

//         return $response->json();
//     }


//  public function submitProductFeed($payload)
//     {
//         $response = Http::withoutVerifying()->withHeaders([
//         'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
//         'WM_SEC.ACCESS_TOKEN' => $this->getAccessToken(),
//             'WM_SVC.NAME'         => $this->marketplace,
//             'Accept'              => 'application/json',
//             'Content-Type'        => 'application/json',
//         ])->post("https://marketplace.walmartapis.com/v3/feeds?feedType=MP_ITEM",$payload);

//         return $response->body(); 
//     }

//     public function checkFeedStatus($feedId)
//     {
//         $response = Http::withoutVerifying()->withHeaders([
//             'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
//           'WM_SEC.ACCESS_TOKEN' => $this->getAccessToken(),
//             'WM_SVC.NAME'         => $this->marketplace,
//             'Accept'              => 'application/json',
//         ])->get("https://marketplace.walmartapis.com/v3/feeds/$feedId");

//         return $response->body();
//     }

     
    public function getSpec($productType)
    {
        // $productType='Baby Blankets';
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
            'WM_SEC.ACCESS_TOKEN' => $accessToken,
            'WM_SVC.NAME'         => $this->marketplace,
            'Accept'              => 'application/json',
            'Content-Type'        => 'application/json',
        ])->post($this->apiBaseEndpoint.'/v3/items/spec', [
            'feedType'     => 'MP_WFS_ITEM',
            'version'      => '5.0.20250121-19_24_23-api',
            'productTypes' => [$productType],
        ]);
        return $response->json();
    }


    public function catalogSearch($productType)
    {
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()->withHeaders([
            'WM_SEC.ACCESS_TOKEN' => $accessToken,
            'WM_SVC.NAME'         => $this->marketplace,
            'Accept'              => 'application/json',
            'Content-Type'        => 'application/json',
        ])->post($this->apiBaseEndpoint.'/v3/items/catalog/search?page=0&limit=100', [
            'query' => ['field' => 'productName','value' => $productType,],
            'sort' => ['field' => 'num_reviews','order' => 'ASC',],
            'filters' => [['field'  => 'num_reviews','op'     => 'greater_than','values' => ['0'],],],
        ]);
        return $response->json();
    }

    public function GetItemAssociations($sku)
    {
        $accessToken = $this->getAccessToken();    
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
            'WM_SEC.ACCESS_TOKEN' => $accessToken,
            'WM_SVC.NAME'         => $this->marketplace,
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
            ])->post($this->apiBaseEndpoint.'/v3/items/associations', [
            'items' => [['sku' => $sku],],
            ]);
        return $response->json();
    }

    
    public function submitFeed($payload)
    {
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization'           => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
            'WM_SEC.ACCESS_TOKEN'     => $accessToken,
            'WM_SVC.NAME'             => $this->marketplace,
            'Accept'                  => 'application/json',
            'Content-Type'            => 'application/json',
        ])->post('https://marketplace.walmartapis.com/v3/feeds?feedType=MP_ITEM', $payload);

        return $response->json();
    }


//   public function getProductRecommendations($productName)
//     {
//         $accessToken = $this->getAccessToken();
//         $response = Http::withoutVerifying()->withHeaders([
//             'WM_SEC.ACCESS_TOKEN' => $accessToken,
//             'WM_SVC.NAME'         => $this->marketplace,
//             'Accept'              => 'application/json',
//             'Content-Type'        => 'application/json',
//         ])->post($this->apiBaseEndpoint.'/v3/items/catalog/search?page=0&limit=100', ['query' => $productName]);
//         return $response->json();
//     }

    public function getProductRecommendations($productName)
    {
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()->withHeaders([
            'WM_SEC.ACCESS_TOKEN' => $accessToken,
            'WM_SVC.NAME'         => $this->marketplace,
            'Accept'              => 'application/json',
        ])->get($this->apiBaseEndpoint . '/v3/items/walmart/search', [
            'query' => $productName,
            'limit' => 100,
            'page'  => 0,
        ]);
        return $response->json();
    }

   public function formBuilderData($schema, $required = [], $path = '')
{
    $fields = [];

    // Ensure we have properties to iterate over
    if (!isset($schema['properties']) || !is_array($schema['properties'])) {
        return $fields;
    }

    foreach ($schema['properties'] as $key => $prop) {
        $currentPath = $path ? "$path.$key" : $key;
        $isRequired = in_array($key, $required);

        $field = [
            'name' => $key,
            'path' => $currentPath,
            'type' => $prop['type'] ?? 'string',
            'title' => $prop['title'] ?? $key,
            'description' => $prop['description'] ?? '',
            'required' => $isRequired,
            'examples' => $prop['examples'] ?? null,
        ];

        // Handle enums (dropdowns)
        if (isset($prop['enum'])) {
            $field['enum'] = $prop['enum'];
            $field['inputType'] = 'select';
        }

        // Handle string formats (e.g., URI, date-time)
        if (isset($prop['format'])) {
            $field['format'] = $prop['format'];
            if ($prop['format'] === 'uri') {
                $field['inputType'] = 'url';
            } elseif ($prop['format'] === 'date-time') {
                $field['inputType'] = 'datetime-local';
            }
        }

        // Handle constraints
        foreach (['minLength', 'maxLength', 'minimum', 'maximum', 'multipleOf'] as $constraint) {
            if (isset($prop[$constraint])) {
                $field[$constraint] = $prop[$constraint];
            }
        }

        // Handle nested objects
        if ($prop['type'] === 'object' && isset($prop['properties'])) {
            $nestedRequired = $prop['required'] ?? [];
            $field['children'] = self::formBuilderData($prop, $nestedRequired, $currentPath);
            $field['inputType'] = 'group';
        }

        // Handle arrays
        if ($prop['type'] === 'array') {
            $field['minItems'] = $prop['minItems'] ?? 0;
            $field['maxItems'] = $prop['maxItems'] ?? null;

            if (isset($prop['items'])) {
                $items = $prop['items'];

                // Check if array items are objects
                if (isset($items['type']) && $items['type'] === 'object' && isset($items['properties'])) {
                    $itemRequired = $items['required'] ?? [];
                    $field['arrayItemType'] = 'object';
                    $field['arrayItemSchema'] = self::formBuilderData($items, $itemRequired, $currentPath."[]");
                }
                // Handle array of enums (e.g., colorCategory)
                elseif (isset($items['enum'])) {
                    $field['arrayItemType'] = 'enum';
                    $field['arrayItemEnum'] = $items['enum'];
                    $field['inputType'] = 'multi-select'; // or keep as 'array' with enum
                }
                // Handle array of primitives (string, number, etc.)
                else {
                    $field['arrayItemType'] = $items['type'] ?? 'string';
                }
            }
            $field['inputType'] = 'array';
        }

        $fields[] = $field;
    }

    return $fields;
}




}