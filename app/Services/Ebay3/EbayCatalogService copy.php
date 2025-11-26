<?php

namespace App\Services\Ebay;

use Illuminate\Support\Facades\Http;
use App\Services\Ebay\OAuthService;
use Illuminate\Support\Facades\Log;

class EbayCatalogService
{
    private $accessToken;

    public function __construct()
    {        
        $this->accessToken = (new OAuthService())->getAccessToken();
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
   public function getDefaultCategoryTreeId(string $marketplaceId = 'EBAY_US'): array
{
    $response = Http::withoutVerifying()
        ->withToken($this->accessToken)
        ->get('https://api.ebay.com/commerce/taxonomy/v1/get_default_category_tree_id',[
            'marketplace_id' => $marketplaceId,
        ]);

    if ($response->failed()) {
        Log::error('Failed to fetch default category tree ID', [
            'marketplace_id' => $marketplaceId,
            'response' => $response->json(),
        ]);

        throw new \RuntimeException('Could not retrieve default category tree ID.');
    }

    return $response->json(); // Contains categoryTreeId and categoryTreeVersion
}

public function getCategorySuggestions(string $query, string $marketplaceId = 'EBAY_US')
{     
   $title = 'speaker stand';
$response = Http::withoutVerifying()->withHeaders([
    'Authorization' => 'Bearer ' . $this->accessToken,
    'X-EBAY-C-MARKETPLACE-ID' => 'EBAY-US',
    'Accept-Encoding' => 'gzip, deflate',
])->get('https://api.ebay.com/commerce/taxonomy/v1/category_tree/0/get_category_suggestions', [
    'q' => $title
]);
    // dd($response);
if ($response->successful()) {
    $json = $response->json();

    foreach ($json['categorySuggestions'] ?? [] as $suggestion) {
        $category = $suggestion['category'];
        $ancestors = $suggestion['categoryTreeNodeAncestors'];

        echo "🗂️ {$category['categoryName']} (ID: {$category['categoryId']})\n";
        foreach ($ancestors as $ancestor) {
            echo "   ↳ {$ancestor['categoryName']} (ID: {$ancestor['categoryId']})\n";
        }
        echo "\n";
    }
} else {
    logger()->error('eBay API error', [
        'status' => $response->status(),
        'body' => $response->body(),
    ]);
}


}
    // STEP 2 

    public function submitProductListing(string $sku): array
{
    $token = (new OAuthService())->getAccessToken();

    // ===== 1. Create Inventory Item =====
    $inventoryPayload = [
    'availability' => [
        'shipToLocationAvailability' => [
            'quantity' => 10,
        ],
    ],
    'condition' => 'NEW',
    'product' => [
        'title' => 'Dummy Wireless Headphones',
        'description' => 'This is a test product for API integration.',
        'aspects' => [
            'Brand' => ['Generic'],
            'Color' => ['Black'],
            'Type' => ['Headphones'],
        ],
        'imageUrls' => [
            'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/PlaceholderLC.png/300px-PlaceholderLC.png'
        ],
    ],
];
 $token = (new OAuthService)->getAccessToken();

        $response = Http::withoutVerifying()
        ->withToken($token)
            ->put("https://api.ebay.com/sell/inventory/v1/inventory_item/{$sku}", $inventoryPayload);

        if (!$response->ok()) {
            dd($response);
            throw new \Exception('Failed to create inventory item: ' . json_encode($response->json()));
        }

        return $response->json();

    if (!$inventoryResponse->ok()) {
        throw new \Exception('Failed to create inventory item: ' . $inventoryResponse->body());
    }

    // ===== 2. Create Offer =====
    $offerPayload = [
        'sku' => $sku,
        'categoryId' => '179852', // Leaf category: Cell Phones & Smartphones > Other
        'listingDescription' => 'Check out this amazing dummy phone!',
        'listingPolicies' => [
            'fulfillmentPolicyId' => 'YOUR_FULFILLMENT_POLICY_ID', // ← Replace with real ID
            'paymentPolicyId' => 'YOUR_PAYMENT_POLICY_ID',         // ← Replace with real ID
            'returnPolicyId' => 'YOUR_RETURN_POLICY_ID',           // ← Replace with real ID
        ],
        'listingPrice' => [
            'value' => '29.99',
            'currency' => 'USD',
        ],
        'quantity' => 5,
        'merchantLocationKey' => 'WAREHOUSE_1',
        'format' => 'FIXED_PRICE',
        'marketplaceId' => 'EBAY_US',
    ];

    $offerResponse = Http::withoutVerifying()
        ->withToken($token)
        ->put("https://api.ebay.com/sell/inventory/v1/offer/{$sku}", $offerPayload);

    if (!$offerResponse->ok()) {
        throw new \Exception('Failed to create offer: ' . $offerResponse->body());
    }

    // ===== 3. Publish Offer (make it live) =====
    $publishResponse = Http::withoutVerifying()
        ->withToken($token)
        ->post("https://api.ebay.com/sell/inventory/v1/offer/{$sku}/publish/");

    if (!$publishResponse->successful()) {
        // Publishing can fail even if offer is valid (e.g., policy issues)
        // But offer creation is the main step
        \Log::warning('Offer created but failed to publish', [
            'sku' => $sku,
            'response' => $publishResponse->body(),
        ]);
    }

    return [
        'inventory' => $inventoryResponse->json(),
        'offer' => $offerResponse->json(),
        'published' => $publishResponse->successful(),
    ];
}

 

     public function searchProductTypes(string $itemName = ''): array
    {
        $token = (new OAuthService)->getAccessToken();
        
        $response = Http::withoutVerifying()
            ->withToken($token)
            ->get('https://api.ebay.com/sell/metadata/v1/product_type', [
                'q' => $itemName,
            ]);

        if ($response->status() === 404) {
            Log::warning('Product type endpoint returned 404', ['itemName' => $itemName]);
            throw new \RuntimeException('Product type endpoint returned 404. Check your query or token.');
        }

        if ($response->failed()) {
            Log::error('Product type search failed', [
                'itemName' => $itemName,
                'response' => $response->json(),
            ]);
            throw new \RuntimeException('Failed to search product types.');
        }

        return $response->json();
    }
}


