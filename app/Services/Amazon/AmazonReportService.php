<?php

namespace App\Services\Amazon;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use League\Csv\Reader;

class AmazonReportService
{
   protected $channel;
    protected $marketplaceId;
    protected $sellerId;
    protected $accessToken;


     public function __construct($channel='Amazon')
    {
        $this->channel = $channel;
        $this->marketplaceId = config("channel.{$channel}.marketplace_id");
        $this->sellerId = config("channel.{$channel}.seller_id");
        $this->accessToken = config("channel.{$channel}.access_token", 'default_token');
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

     public function getReport($reportId)
    {        
        // $reportid = $this->startReporting();
        $checkReportStatus = $this->checkReportStatus($reportId);         
        $reportDocument=$this->fetchReportDocument($checkReportStatus['reportDocumentId']);
        $fetchInventoryReport=$this->fetchInventoryReport($reportDocument['url'],$checkReportStatus['reportDocumentId']);
        return $fetchInventoryReport;
    }

     public function startReporting()
    {        
        $payload=[
            'reportType'=>"GET_MERCHANT_LISTINGS_DATA",
            "marketplaceIds"=> [env('SPAPI_LWA_MARKETPLACE_ID')],
        ];
        $reportRequest = $this->makeApiRequest("/reports/2021-06-30/reports", false, 'POST', [], $payload, false);
        return $reportRequest;
    }

     public function checkReportStatus($reportId)
    {               
        $reportStatus = $this->makeApiRequest("/reports/2021-06-30/reports/$reportId", false, 'GET', [], [], false);
        return $reportStatus;
    }

    public function fetchReportDocument($documentId){
        $reportDocument = $this->makeApiRequest("/reports/2021-06-30/documents/$documentId", false, 'GET', [], [], false);
        return $reportDocument;
    }

    public function fetchInventoryReport($documentUrl,$documentId=null){
     $response = Http::withoutVerifying()->get($documentUrl);

    if ($response->successful()) {
        $body = $response->body(); // Use body() for plain text or binary
        // Process the response
    } else {
        throw new \Exception('Amazon SP-API request failed: ' . $response->status());
    }

    }

}