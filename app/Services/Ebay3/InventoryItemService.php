<?php
// app/Services/Ebay/InventoryItemService.php
namespace App\Services\Ebay;

use Illuminate\Support\Facades\Http;

class InventoryItemService
{
    public function createItem(string $sku, array $payload): array
    {
        $token = (new OAuthService)->getAccessToken();

        $response = Http::withoutVerifying()
        ->withToken($token)
            ->put("https://api.ebay.com/sell/inventory/v1/inventory_item/{$sku}", $payload);

        if (!$response->ok()) {
            throw new \Exception('Failed to create inventory item: ' . json_encode($response->json()));
        }

        return $response->json();
    }
}