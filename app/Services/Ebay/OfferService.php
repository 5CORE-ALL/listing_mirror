<?php
// app/Services/Ebay/OfferService.php
namespace App\Services\Ebay;

use Illuminate\Support\Facades\Http;

class OfferService
{
    public function createOffer(array $payload): array
    {
        $token = (new OAuthService)->getAccessToken();

        $response = Http::withoutVerifying()
        ->withToken($token)
            ->post("https://api.ebay.com/sell/inventory/v1/offer", $payload);

        if (!$response->ok()) {
            throw new \Exception('Failed to create offer: ' . json_encode($response->json()));
        }

        return $response->json();
    }

    public function publishOffer(string $offerId): array
    {
        $token = (new OAuthService)->getAccessToken();

        $response = Http::withoutVerifying()
        ->withToken($token)
            ->post("https://api.ebay.com/sell/inventory/v1/offer/{$offerId}/publish");

        if (!$response->ok()) {
            throw new \Exception('Failed to publish offer: ' . json_encode($response->json()));
        }

        return $response->json();
    }
}