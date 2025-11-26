<?php

namespace App\Services\Ebay3;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OAuthService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $refreshToken;

    public function __construct()
    {
        $this->clientId = env('EBAY_3_APP_ID');
        $this->clientSecret = env('EBAY_3_CERT_ID');
        $this->refreshToken = env('EBAY_3_REFRESH_TOKEN');
    }

    /**
     * Retrieve eBay access token using refresh token.
     */
    public function getAccessToken(): string
    {
        $basicAuth = base64_encode("{$this->clientId}:{$this->clientSecret}");

       $url = 'https://api.ebay.com/identity/v1/oauth2/token';

        $response = Http::withoutVerifying()
            ->asForm()
            ->withHeaders([
                'Authorization' => "Basic {$basicAuth}",
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ])
            ->post($url, [
                'grant_type'    => 'refresh_token',
                'refresh_token' => $this->refreshToken,
                // 'scope'         => 'https://api.ebay.com/oauth/api_scope/sell.inventory https://api.ebay.com/oauth/api_scope/sell.account',
            ]);

        if ($response->failed()) {
            Log::error('eBay Access Token Retrieval Failed', [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);

            throw new RuntimeException('Unable to retrieve eBay access token. Response: ' . json_encode($response->json()));
        }

        $data = $response->json();

        if (!isset($data['access_token'])) {
            Log::error('eBay response missing access_token', ['response' => $data]);
            throw new RuntimeException('eBay response missing access_token.');
        }

        return $data['access_token'];
    }
}
