<?php

namespace App\Services\Temu;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
class TemuApiService
{


    private function generateSignValue($requestBody){
        // Environment/config variables
        $appKey = env('TEMU_APP_KEY');
        $appSecret = env('TEMU_SECRET_KEY');
        $accessToken = env('TEMU_ACCESS_TOKEN');
        $timestamp = time();

        // Top-level params
        $params = [
            'access_token' => $accessToken,
            'app_key' => $appKey,
            'timestamp' => $timestamp,
            'data_type' => 'JSON',
        ];

        // Flatten and sort for signing
        $signParams = array_merge($params, $requestBody);
        ksort($signParams);

        $temp = '';
        foreach ($signParams as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            }
            $temp .= $key . $value;
        }

        $signStr = $appSecret . $temp . $appSecret;
        $sign = strtoupper(md5($signStr));
        $params['sign'] = $sign;

        return array_merge($params, $requestBody);
    }


    public function getCategoryRecommendations($product)
{
    $timestamp = time(); // UNIX timestamp

      $requestBody = [
        "type" => "bg.local.goods.category.recommend",
        "goodsName"     => $product,
        ];

    $signedRequest = $this->generateSignValue($requestBody);

    try {
        $response = Http::withoutVerifying()->withHeaders([
            'Content-Type' => 'application/json'
        ])->post('https://openapi-b-eu.temu.com/openapi/router', $signedRequest);

        return $response->json(); // or dd($response->body()) for debugging
    } catch (\Exception $e) {
        Log::error("Temu category recommendation failed: " . $e->getMessage());
        return ['error' => 'Request failed'];
    }
}

  public function getInventory($product)
    {

            $requestBody = [
                "type" => "bg.local.goods.category.recommend",
                "goodsName" => $product,
            ];

            $signedRequest = $this->generateSignValue($requestBody);
            $request = Http::withHeaders(['Content-Type' => 'application/json']);

            // Only disable SSL verification in local dev (not recommended for production)
            if (env('FILESYSTEM_DRIVER') === 'local') {$request = $request->withoutVerifying();}

            try {
                $response = $request->post('https://openapi-b-us.temu.com/openapi/router', $signedRequest);
            } catch (\Exception $e) { Log::error("HTTP request exception on page {$pageNumber}: " . $e->getMessage()); }

            if ($response->failed()) { Log::error("Request failed (page {$pageNumber}) with status: " . $response->status() . ", body: " . $response->body());}
            dd($response->body());
            $data = $response->json();

    }
}
