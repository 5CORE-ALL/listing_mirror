<?php

namespace App\Services\Ebay;

use Illuminate\Support\Facades\Http;
use App\Services\Ebay\OAuthService;
use Illuminate\Support\Facades\Log;

class EbayCatalogService
{
    private $accessToken;
    protected string $marketplaceId = 'EBAY_US';
    protected int $categoryTreeId = 0;

    public function __construct()
    {
        $this->accessToken = (new OAuthService())->getAccessToken();
    }

    protected function headers(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->accessToken,
            'X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId,
            'Accept' => 'application/json',
        ];
    }


    // STEP 1

     public function searchCatalogByKeywords(string $query)
    {
        $response = Http::withoutVerifying()

            ->withToken($this->accessToken)
            ->get('https://api.ebay.com/commerce/catalog/v1_beta/product_summary/search', [
                'q' => $query,
                'limit' => 10,
                 'fieldgroups' => 'ASPECT_REFINEMENTS',
            ]);

        if ($response->failed()) {
            Log::error('eBay Catalog Search Failed', [
                'query' => $query,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Failed to search eBay catalog.');
        }

        return $response->json();
    }

    // STEP 1


    // STEP 2
   public function getCategorySuggestions(string $query = '') //Drum Throne
{
    $marketplaceId='';
    $category_tree_id=0;
    $response = Http::withoutVerifying()
        ->withToken($this->accessToken)
        ->get('https://api.ebay.com/commerce/taxonomy/v1/category_tree/'.$category_tree_id.'/get_category_suggestions',[
            'q' => $query,]);

    if ($response->failed()) {
        Log::error('Failed to fetch default category tree ID', [
            // 'marketplace_id' => $marketplaceId,
            'response' => $response->json(),
        ]);

        throw new \RuntimeException('Could not retrieve default category tree ID.');
    }

    return $response->json(); // Contains categoryTreeId and categoryTreeVersion
}
 // STEP 2

//  STEP3

    public function getItemAspects(string $categoryId)
    {
        $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->get("https://api.ebay.com/commerce/taxonomy/v1/category_tree/{$this->categoryTreeId}/get_item_aspects_for_category", [
                'category_id' => $categoryId,
            ]);

        if ($response->failed()) {
            Log::error('Failed to fetch item aspects', [
                'category_id' => $categoryId,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Could not retrieve item aspects.');
        }

        return $response->json();
    }



    public function getProductAdoptionPolicies(string $categoryId)
    {
        $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->get('https://api.ebay.com/sell/metadata/v1/product_adoption_policy', [
                'category_id' => $categoryId,
                'marketplace_id' => $this->marketplaceId,
            ]);

        if ($response->failed()) {
            Log::error('Failed to fetch product adoption policies', [
                'category_id' => $categoryId,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Could not retrieve product adoption policies.');
        }

        return $response->json();
    }

    public function getItemConditionPolicies(string $categoryId)
    {
        $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->get('https://api.ebay.com/sell/metadata/v1/marketplace/'.$this->marketplaceId.'/get_item_condition_policies', [
                'category_id' => $categoryId,
                'marketplace_id' => $this->marketplaceId,
            ]);
        if ($response->failed()) {
            Log::error('Failed to fetch item condition policies', [
                'category_id' => $categoryId,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Could not retrieve item condition policies.');
        }

        return $response->json();
    }




    public function getListingStructurePolicies(string $categoryId)
    {
        $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->get('https://api.ebay.com/sell/metadata/v1/marketplace/EBAY_US/get_listing_structure_policies?filter='.$categoryId, []);

        if ($response->failed()) {
            Log::error('Failed to fetch listing structure policies', [
                'category_id' => $categoryId,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Could not retrieve listing structure policies.');
        }

        return $response->json();
    }

    public function getNegotiatedPricePolicies(string $categoryId)
{
    $response = Http::withoutVerifying()->withToken($this->accessToken)
        ->get("https://api.ebay.com/sell/metadata/v1/marketplace/{$this->marketplaceId}/get_negotiated_price_policies", [
            'filter' => "categoryIds:{{$categoryId}}"
        ]);

    if ($response->failed()) {
        throw new \RuntimeException('Failed to fetch negotiated price policies.');
    }

    return $response->json();
}


public function getItemRestrictions(string $categoryId)
{
    $response = Http::withoutVerifying()->withToken($this->accessToken)
        ->get("https://api.ebay.com/sell/metadata/v1/marketplace/{$this->marketplaceId}/get_item_restrictions", [
            'filter' => "categoryIds:{{$categoryId}}"
        ]);

    if ($response->failed()) {
        throw new \RuntimeException('Failed to fetch item restrictions.');
    }

    return $response->json();
}




//  STEP3


public function getItemAspectsforCategories($categoryId){
$response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->get('https://api.ebay.com/commerce/taxonomy/v1/category_tree/0/get_item_aspects_for_category?category_id='.$categoryId, []);

        if ($response->failed()) {
            Log::error('Failed to fetch Item Aspects for Categories', [
                'category_id' => $categoryId,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException('Could not retrieve Item Aspects for Categories.');
        }

        return $response->json();
}

public function pushToEbay(array $payload)
{
    $sku = $payload['sku'];
    $endpoint = "https://api.ebay.com/sell/inventory/v1/inventory_item/{$sku}";
    // Validate access token
    if (empty($this->accessToken)) {
        throw new \Exception('Access token is missing or not set.');
    }

    $headers = [
        'Authorization' => 'Bearer ' . $this->accessToken,
        'Content-Type' => 'application/json',
        'Content-Language'=>'en-US'
    ];

    $response = Http::withoutVerifying()
        ->withHeaders($headers)
        ->put($endpoint, $payload);
    dd($response->body());
    if ($response->successful()) {
        return $response->json();
    }

    Log::error('eBay Inventory Push Failed', ['response' => $response->body()]);
    throw new \Exception('Failed to push inventory item to eBay');
}

public function verifyListing(string $sku)
{
    $token = $this->accessToken;

    $headers = [
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json',
    ];

    $inventoryResponse = Http::withoutVerifying()
        ->withHeaders($headers)
        ->get("https://api.ebay.com/sell/inventory/v1/inventory_item/{$sku}");


    $offerResponse = Http::withoutVerifying()
        ->withHeaders($headers)
        ->get("https://api.ebay.com/sell/inventory/v1/offer", ['sku' => $sku]);

//         if (!$inventoryResponse->successful() || !$offerResponse->successful()) {
//     Log::error('eBay listing verification failed', [
//         'inventory' => $inventoryResponse->body(),
//         'offer' => $offerResponse->body(),
//     ]);
//     throw new \Exception('Listing verification failed');
// }



    return [
        'inventory' => $inventoryResponse->json(),
        'offer' => $offerResponse->json(),
    ];
}


}


