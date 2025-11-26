<?php

namespace App\Services\Amazon;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Services\Amazon\Cache;


class AmazonListingService
{
    protected $channel;
    protected $marketplaceId;
    protected $sellerId;
    protected $accessToken;

    public function __construct($channel)
    {
        $this->channel = $channel;
        $this->marketplaceId = config("channel.{$channel}.marketplace_id");
        $this->sellerId = config("channel.{$channel}.seller_id");
        $this->accessToken = config("channel.{$channel}.access_token", 'default_token');
    }

    public function createDraftListing(Product $product)
    {
        $keyword = $this->detectProductType($product);
        $productType=$this->getProductTypeSchemaKeyword($keyword);
        $schema = $this->getProductTypeSchema($productType['productTypes'][0]['name']);
        // $schemas = $this->getallproductTypes();
        // $schema1 = $this->getProductTypeSchema();

        $payload = $this->mapToAmazonSchema($product, $schema);
        $stock = ProductStock::where('product_id', $product['id'])->first();
        if (!$stock || !$stock->sku) {
    Log::channel('amazon')->error('SKU missing for product', [
        'product_id' => $product['id'],
        'channel'    => $this->channel,
    ]);
    return;
}

$sku = $stock->sku;
$accessToken = $this->getAccessToken();

if (!$accessToken) {
    Log::channel('amazon')->error('Access token retrieval failed', [
        'sku'     => $sku,
        'channel' => $this->channel,
    ]);
    return;
}
$response = Http::withoutVerifying()
    ->withHeaders([
        'Authorization' => "Bearer {$accessToken}",
        'Content-Type'  => 'application/json',
        'Accept'        => 'application/json',
        'x-amz-access-token' => $accessToken,
    ])->withToken($accessToken)
    ->baseUrl('https://sellingpartnerapi-na.amazon.com')
    // ->put("/listings/2021-08-01/items/{$this->sellerId}/{$sku}", [
    ->put("/listings/2021-08-01/items/{$this->sellerId}/{$sku}?marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&issueLocale=en_US", [
        'productType'    => $productType,
        'issueLocale' => 'en_US',
        // 'marketplaceIds' => [$this->marketplaceId],
        'marketplaceIds' => [env('SPAPI_LWA_MARKETPLACE_ID')],
        'attributes'     => $payload,
        'listingStatus'  => 'DRAFT',
    ]);

if ($response->successful()) {
    Log::channel('amazon')->info('Draft listing created', [
        'sku'      => $sku,
        'channel'  => $this->channel,
        'response' => $response->json(),
    ]);
} else {
    Log::channel('amazon')->error('Draft listing failed', [
        'sku'     => $sku,
        'channel' => $this->channel,
        'error'   => $response->body(),
    ]);
}


        return $response->json();
    }

    protected function detectProductType(Product $product)
    {
        $category = Category::where('id', $product->category_id)->first();
        $categoryName = $category?->category_translations->first()?->name
        ?? $category?->name
        ?? 'generic';
        return $categoryName;
        // return match (strtolower($categoryName)) {
        //     'Books' => 'book',
        //     'Electronics' => 'electronics_accessory',
        //     'multitool' => 'MULTITOOL',
        //     default => 'generic',
        // };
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
        // $response = Http::asForm()->post($url, [
        //     'grant_type' => 'refresh_token',
        //     'refresh_token' => $this->refreshToken,
        //     'client_id' => $this->clientId,
        //     'client_secret' => $this->clientSecret,
        // ]);
        $data = $response->json();
        return $data['access_token'];
    }

    private function makeApiRequest(string $endpoint, bool $isexternal = false, string $method = 'GET', array $params = [], array $payload = [], bool $useSandbox = false)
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

            // Debug output
            // dd(response()->json([
            //     'status' => $response->status(),
            //     'successful' => $response->successful(),
            //     'response_body' => $response->json() ?? $response->body(),
            //     'request_data' => $payload ?: $params,
            //     'headers_sent' => $response->transferStats->getRequest()->getHeaders(),
            //     'sandbox' => $useSandbox,
            // ]));

            return $response->json();
        } catch (\Exception $e) {
            Log::error("SP-API Request Error [{$method} {$endpoint}]: " . $e->getMessage());
            return null;
        }
    }


protected function getallproductTypes()
{
    $endpoint = '/definitions/2020-09-01/productTypes';
    $params = ['marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),];
    $productTypes=$this->makeApiRequest($endpoint,false,'GET', $params,[],false);
    return $productTypes;
}


protected function getProductTypeSchemaKeyword($keywords){
    $params = [
        'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
        'keywords'=>$keywords,
        'locale'=>'en_US'
    ];
    $productTypes=$this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes",true,'GET', $params,[],false);
    return $productTypes;
}

protected function getProductTypeSchema($productType){

    $params = [
        'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
        'sellerId'=> env('SPAPI_LWA_SELLER_ID'),
        'requirements'=>'LISTING',
        'requirementsEnforced'=>'ENFORCED',
        'productTypeVersion'=>'LATEST',
        'locale'=>'DEFAULT'
    ];
    $productTypes=$this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes/{$productType}",true,'GET', $params,[],false);
    // $productTypes=$this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes?keywords={$productType}&marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&locale=en_US",true,'GET', $params,[],false);
    return $productTypes;
}
protected function getProductTypeSchema0(string $productType): array
{
    // Build endpoint dynamically
    $endpoint = "/definitions/2020-09-01/productTypes/{$productType}";

    // Query parameters
    $queryParams = [
        'marketplaceIds'       => [$this->marketplaceId],
        'sellerId'             => $this->sellerId,
        'requirements'         => 'LISTING',
        'requirementsEnforced' => 'ENFORCED',
        'productTypeVersion'   => 'LATEST',
        'locale'               => 'DEFAULT',
    ];

    // Optional: cache the response for performance
    $cacheKey = "product_type_schema_{$productType}_{$this->marketplaceId}";
      $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->get($endpoint, $queryParams);

    return $response->json('schema') ?? [];
}

    protected function Old(string $productType)
    {
        // Ideally cache this response
        $testUrl="definitions/2020-09-01/productTypes/MULTITOOL?marketplaceIds={{marketplace}}&sellerId={{sellerId}}&requirements=LISTING&requirementsEnforced=ENFORCED&productTypeVersion=LATEST&locale=DEFAULT";
        $response = Http::withoutVerifying()->withToken($this->accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->get($testUrl, ['marketplaceIds' => [$this->marketplaceId],]);
        // $endpoint = '/definitions/2020-09-01/productTypes/'.$productType;
        // $params = [
        //     'marketplaceId' => $this->marketplaceId,
        //     'sellerId' => $this->sellerId
        //     ];
        // $result= $this->makeApiRequest($endpoint,false,'GET', $params,[],false);
        // return $result->json()['schema'] ?? [];
        return $response['schema'] ?? [];
    }
protected function mapToAmazonSchema(Product $product, array $schemaResponse): array
{
    $categoryName = optional($product->categories->first())->name;
    $mapped = [];

    // Extract all required fields from schema
    $requiredFields = $this->extractRequiredFields($schemaResponse);

    // Define internal-to-Amazon field mapping
    $fieldMap = [
        'item_name'      => $product->name,
        'title'      => $product->name,
        'sku'        => $product->sku ?? '',
        'price'      => $product->unit_price,
        'brand'          => $product->brand->name ?? 'Generic',
        'product_description' => $product->description,
        'list_price'     => [
            'currency' => 'USD',
            'amount'   => $product->unit_price,
        ],
        'main_product_image_locator' => $product->image_url,
        'productType'    => $categoryName,
        'manufacturer'   => $product->manufacturer ?? $product->brand->name ?? 'Generic',
        'item_type_keyword' => $product->item_type ?? null,
        'color'          => $product->color ?? null,
        'size'           => $product->size ?? null,
        'gtin'           => $product->gtin ?? null,
        'material'       => $product->material ?? null,
        'batteries_required' => $product->batteries_required ?? false,
        'country_of_origin'  => 'US',
        'model_number'   => $product->model_number ?? null,
        "item_package_weight" =>100,
        'lithium_battery'=> true,
        'gpsr_manufacturer_reference'=>'5 Core',
        'other_product_image_locator_1'=>$product->image_url,
        'purchasable_offer'=>$product->unit_price,
        'ink'=>'noink',
        // 'batteries_required'=>false,
        'item_display_weight'=>500,
        'ships_globally'=>true,
        'package_contains_sku'=>'',
        'scent'=>'no scent',
        'number_of_items'=>1,
        'child_parent_sku_relationship'=>'',
        'pattern'=>'',
        'other_offer_image_locator_4'=>$product->image_url,
        'generic_keyword'=>'',
        'main_offer_image_locator'=>$product->image_url,
        'number_of_boxes'=>1,
        'has_multiple_battery_powered_components'=>false,
        'merchant_suggested_asin'=>'',
        'battery'=>'',
        'other_offer_image_locator_1'=>$product->image_url,
        'condition_note'=>'New',
        'item_type_keyword'=>'',
        'california_proposition_65'=>'',
        'swatch_product_image_locator'=>$product->image_url,
        'ghs_chemical_h_code'=>'',
        'folded_size'=>1,
        'merchant_release_date'=>'02-01-2025',
        'product_tax_code'=>'1',
        'is_battery_non_spillable'=>true,
        'condition_type'=>'New',
        'externally_assigned_product_identifier'=>'1',
        'number_of_pieces'=>1,
        'other_product_image_locator_8'=>$product->image_url,
        'package_level'=>'',
        'customer_package_type'=>'',
        'parentage_level'=>'safe',
        'lens'=>'',
        'batteries_included'=>false,
        'material'=>'',
        'map_policy'=>'',
        'number_of_lithium_ion_cells'=>'',
        'other_offer_image_locator_2'=>'',
        'other_product_image_locator_5'=>'',
        'league_name'=>'',
        'team_name'=>'',
        'is_this_product_subject_to_buyer_age_restrictions'=>false,
        'tension_level'=>0,
        'other_offer_image_locator_5'=>$product->image_url,
        'other_product_image_locator_2'=>$product->image_url,
        'bullet_point'=>$product->description,
        'included_components'=>'test',
        'other_product_image_locator_3'=>$product->image_url,
        'item_shape'=>'round',
        'contains_battery_or_cell'=>false,
        'country_of_origin'=>'IN',
        'variation_theme'=>'',
        'configuration'=>'',
        'supplemental_condition_information'=>'new',
        'size'=>10,
        'has_replaceable_battery'=>false,
        'fcc_radio_frequency_emission_compliance'=>0,
        'wattage'=>0,
        'num_batteries'=>0,
        'has_less_than_30_percent_state_of_charge'=>false,
        'part_number'=>1,
        'supplier_declared_has_product_identifier_exemption'=>false,
        'gift_options'=>0,
        'other_product_image_locator_6'=>$product->image_url,
        'model_name'=>'test',
        'power_source_type'=>'no power',
        'style'=>'',
        'hazmat'=>'',
        'non_lithium_battery_energy_content'=>'none',
        'voltage'=>0,
        'merchant_shipping_group'=>'',
        'item_weight'=>700,
        'non_lithium_battery_packaging'=>'not required',
        'safety_data_sheet_url'=>'',
        'battery_contains_free_unabsorbed_liquid'=>'No',
        'supplier_declared_dg_hz_regulation'=>'not required',
        'main_product_image_locator'=>$product->image_url,
        'other_offer_image_locator_3'=>$product->image_url,
        'is_oem_sourced_product'=>'Yes'??true,
        'item_package_dimensions'=>30,
        'handmade_classification'=>'handmade',
        'regulatory_compliance_certification'=>'',
        'skip_offer'=>0,
        'other_product_image_locator_4'=>$product->image_url,
        'item_dimensions'=>'13x13',
        'unit_count'=>1,
        'dsa_responsible_party_address'=>'USA',
        'battery_installation_device_type'=>'',
        'max_order_quantity'=>1,
        'other_product_image_locator_7'=>$product->image_url,
        'item_package_quantity'=>1,
        'color'=>'silver',
        'ghs'=>'',
        'hand_orientation'=>'',
        'compliance_media'=>'',
        'number_of_lithium_metal_cells'=>0,
        'product_site_launch_date'=>'2025-01-01',
        'gpsr_safety_attestation'=>'',


        // Add more mappings as needed
    ];

    // Map only required fields
    foreach (array_keys($requiredFields) as $key) {
        $mapped[$key] = $fieldMap[$key] ?? 'test';
    }
    return $mapped;
}

protected function extractRequiredFields(array $schemaResponse): array
{
    $requiredFields = [];

    foreach ($schemaResponse['propertyGroups'] ?? [] as $groupKey => $group) {
        foreach ($group['propertyNames'] ?? [] as $propertyName) {
            $requiredFields[$propertyName] = [
                'group' => $groupKey,
                'value' => '',
            ];
        }
    }

    return $requiredFields;
}


}
