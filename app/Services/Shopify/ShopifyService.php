<?php 
namespace App\Services\Shopify;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    protected $baseUrl;
    protected $accessToken;

    public function __construct()
    {
        $this->baseUrl = "https://" . env('SHOPIFY_STORE') . ".myshopify.com/admin/api/2023-07";
        $this->accessToken = env('SHOPIFY_ACCESS_TOKEN');
    }


    public function createProduct(array $productData) {
        
        $response = Http::withoutVerifying()->withHeaders([
            'X-Shopify-Access-Token' => $this->accessToken,
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/products.json", ['product' => $productData ]);

        return $response->json();
    }
    
}