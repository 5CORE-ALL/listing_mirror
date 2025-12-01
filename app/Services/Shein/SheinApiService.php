<?php

namespace App\Services\Shein;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class SheinApiService
{
     protected $baseUrl = 'https://openapi.sheincorp.com';

  public function __construct()
    {
        $this->openKeyId= env('SHEIN_APP_ID');
        $this->secretKey = env('SHEIN_APP_SECRET');
    }

   public function generateSheinSignature($path, $timestamp, $randomKey)
    {
        $openKeyId = env('SHEIN_OPEN_KEY_ID');
        $secretKey = env('SHEIN_SECRET_KEY');

        $value = $openKeyId . "&" . $timestamp . "&" . $path;

        $key = $secretKey . $randomKey;

        $hmacResult = hash_hmac('sha256', $value, $key, false); // false means return hexadecimal

        $base64Signature = base64_encode($hmacResult);

        $finalSignature = $randomKey . $base64Signature;

        return $finalSignature;
    }

    public function getbrandList(){
$timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/query-brand-list";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            return $response->json()['info']['data'];
            // return $data['info']['data'][0]['categoryId']

        }



public function getSheinCategorySuggestion($product)
{
    $timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/image-category-suggestion";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [
        "productInfo" => $product
        ];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            $data = $response->json();
            // dd($data);
            // return $data['info']['data'][0]['categoryId'];
            return $categoryAttribute=$this->getCategoryAttributeTemplate($data['info']['data'][0]['categoryId']);

            // return $data['info']['data'][0]['categoryId'];
}


public function getCategoryAttributeTemplate($productTypeId=''){
    $timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/query-attribute-template";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [
              "product_type_id_list"=> [$productTypeId]
        ];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }
            return $response->json()['info']['data'][0]['attribute_infos'];
    }

    public function fieldSpecifications($categoryId){
       $timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/query-publish-fill-in-standard";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [
            "category_id"=>$categoryId
        ];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            return $response->json()['info'];
            // return $data['info']['data'][0]['categoryId']
    }

public function getCategoryTree(){
$timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/query-category-tree";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            return $response->json()['info']['data'];
            // return $data['info']['data'][0]['categoryId']

        }

        public function getListingsite(){
$timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/query-site-list";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            return $response->json()['info']['data'];
            // return $data['info']['data'][0]['categoryId']

        }


        public function getSellableSites(){

    $endpoint  = "/open-api/goods/query-category-tree";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
        $payload = [];

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }

            return $response->json()['info']['data'];
            // return $data['info']['data'][0]['categoryId']

        }


        public function publish($data){
            // dd($data);

              $timestamp = now()->timestamp * 1000;
    $endpoint  = "/open-api/goods/product/publishOrEdit";
    $random=Str::random(5);
    $signature = $this->generateSheinSignature($endpoint, $timestamp, $random);
    $url = $this->baseUrl . $endpoint;
    $data['suit_flag']=0;
    $payload =$data;

            $request= Http::withoutVerifying()->withHeaders([
                "Language"       => "en",
                "x-lt-openKeyId" => env('SHEIN_OPEN_KEY_ID'),
                "x-lt-timestamp" => $timestamp,
                "x-lt-signature" => $signature,
                "Content-Type"   => "application/json",
            ]);
            $response =$request->post($url, $payload);
            dd($response->body());
            if (!$response->successful()) {
                throw new \Exception("Shein API Error: " . $response->body());
            }
            return $response->json()['info']['data'][0]['attribute_infos'];
        }



public function BulletPointsShein($bulletPoints, $sku, $productName, $upc){
   if (!is_array($bulletPoints) || empty($bulletPoints)) {
        return ['error' => 'Bullet points must be a non-empty array'];
    }
    // Normalize bullet points
    $cleanedBullets = array_map(function($point) {
        $point = trim($point);
        return strlen($point) > 0 ? ucfirst($point) : null;
    }, $bulletPoints);
    // Filter out nulls
    $cleanedBullets = array_filter($cleanedBullets);

  // Merge into a single description string
    $mergedDescription = implode('. ', $cleanedBullets) . '.';
 $mergedDescription = $metadata . $mergedDescription;
 return [
        'category_id' => null,
        'suit_flag' => 0,
        'multi_language_desc_list' => [
            [
                'language' => 'en',
                'description' => $mergedDescription
            ]
        ]
    ];

    }
    
}
