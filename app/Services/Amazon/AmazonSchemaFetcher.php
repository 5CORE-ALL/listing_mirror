<?php

namespace App\Services\Amazon;

use GuzzleHttp\Client;

class AmazonSchemaFetcher
{
    protected Client $client;
    protected string $lwaToken;
    protected string $region;

    public function __construct(string $lwaToken, string $region = 'us-east-1')
    {
        $this->client = new Client([
            'base_uri' => 'http://sellingpartnerapi-na.amazon.com',
            'verify'   => false
        ]);
        $this->lwaToken = $lwaToken;
        $this->region = $region;
    }

    public function getProductTypeSchema(string $productType, string $marketplaceId = 'ATVPDKIKX0DER'): array
    {
        $response = $this->client->get("/definitions/2020-09-01/productTypes/{$productType}", [
            'headers' => [
                'Authorization' => "Bearer {$this->lwaToken}",
                'Content-Type'  => 'application/json'
            ],
            'query' => [
                'marketplaceIds' => $marketplaceId,
                'requirements'   => 'LISTING'
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
