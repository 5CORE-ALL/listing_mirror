<?php

namespace App\Http\Controllers;

use Log;
use Auth;
use Image;
use Storage;
use Response;
use Carbon\Carbon;
use App\Models\Upload;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use CoreComponentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use JsonSchema\Constraints\Factory;
use Illuminate\Support\Facades\Http;
use JsonSchema\Constraints\Constraint;
use App\Http\Resources\V2\UploadedFileCollection;

use App\Models\MarketplaceListingStatus;
use App\Services\Amazon\AmazonProductService;
use App\Helpers\AmazonProductPayloadHelper;
use App\Http\Controllers\AizUploadController;
use App\Services\Ebay\InventoryItemService;
use App\Services\Ebay\OfferService;
use App\Services\Ebay\OAuthService;
use App\Services\Ebay\EbayCatalogService;

/*** Controller for managing Ebay listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Ebay's Selling Partner API for product listings.
 ***/

class EbayListingProductController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $refreshToken;
    private $devid;

    public function __construct()
    {
        $this->clientId = env('EBAY_APP_ID');
        $this->clientSecret = env('EBAY_CERT_ID');
        $this->refreshToken = env('EBAY_REFRESH_TOKEN');
        $this->devid = env('EBAY_DEV_ID');
    }

    public function create(){
        return view('backend.product.products.Ebay.create');
    }

    public function authToken(){
        $Oauth = (new OAuthService())->getAccessToken();
        dd($Oauth);
    }


    public function getCategoryRecommendations(Request $request){
        $productName=$request->keyword;
        $recommendations = (new EbayCatalogService())->getCategorySuggestions($productName);
        $formatted= $this->formattedRecommendations($recommendations);
           return response()->json([
                'status' => 'success',
                'options'=>$formatted,
            ], 200);
        // return $recommendations;
        //  return response()->json($formatted);

    }

   public function formattedRecommendations($recommendations): array
{
    $formatted = [];

    foreach ($recommendations['categorySuggestions'] as $data) {
        // Sort ancestors by level
        usort($data['categoryTreeNodeAncestors'], function ($a, $b) {
            return $a['categoryTreeNodeLevel'] <=> $b['categoryTreeNodeLevel'];
        });

        // Build breadcrumb path
        $breadcrumb = array_map(function ($node) {
            return $node['categoryName'];
        }, $data['categoryTreeNodeAncestors']);

        $breadcrumb[] = $data['category']['categoryName'];

        $formatted[] = ['label'=>implode(' > ', $breadcrumb),'value'=>$data['category']['categoryId']];
    }

    return $formatted;
}

public function getItemAspect(Request $request){
$categoryId=$request->productType;
$service = new EbayCatalogService();
$item_aspects= $service->getItemAspects($categoryId);
return $item_aspects;

// $listingRules=$service->getListingStructurePolicies($categoryId);
// return $listingRules['listingStructurePolicies'];
}

    public function submitListing(Request $request){}

    public function getCategorySuggestions(){

        $service = new EbayCatalogService();
        $categoryId = '29948';
        $category_suggestions = $service->getCategorySuggestions('Drum Throne');
        dd($category_suggestions);
        $item_aspects= $service->getItemAspects($categoryId)['aspects'] ?? [];
        $conditions=$service->getItemConditionPolicies($categoryId) ?? [];
        $negotiatedPricing = $service->getNegotiatedPricePolicies($categoryId);
        // $restrictions = $service->getItemRestrictions($categoryId);


        // dd(json_encode($conditions));
        $form=$this->renderAspectFormx($item_aspects);
        // dd(json_encode($item_aspects));
        // dd($form);
        return response($form);
        dd("#");

        $combined = [
    'category_id' => $categoryId,
    'category_suggestions' =>$category_suggestions,
    'item_aspects' =>$item_aspects,
    'conditions'=>$conditions,
    'form'=>$form
    // 'product_adoption_policies' => $service->getProductAdoptionPolicies($categoryId),
    // 'item_condition_policies' => $service->getItemConditionPolicies($categoryId)['itemConditions'] ?? [],
    // 'listing_structure_policies' => $service->getListingStructurePolicies($categoryId)['listingStructurePolicies'] ?? [],
];

// dd($combined);


    }

    public function renderAspectTable1(array $aspects): string
{
    $html = '<table border="1" cellpadding="8" cellspacing="0">';
    $html .= '<thead><tr>
                <th>Aspect Name</th>
                <th>Required</th>
                <th>Usage</th>
                <th>Mode</th>
                <th>Values</th>
              </tr></thead><tbody>';

    foreach ($aspects as $aspect) {
        $name = $aspect['localizedAspectName'] ?? '—';
        $required = !empty($aspect['aspectConstraint']['aspectRequired']) ? 'Yes' : 'No';
        $usage = $aspect['aspectConstraint']['aspectUsage'] ?? '—';
        $mode = $aspect['aspectConstraint']['aspectMode'] ?? '—';
        $slug = Str::slug($name);

        $html .= "<tr>
                    <td>{$name}</td>
                    <td>{$required}</td>
                    <td>{$usage}</td>
                    <td>{$mode}</td>
                    <td>";

        if ($mode === 'SELECTION_ONLY') {
            $html .= "<select name=\"{$slug}\">";
            foreach ($aspect['aspectValues'] ?? [] as $value) {
                $val = $value['localizedValue'] ?? '';
                $html .= "<option>{$val}</option>";
            }
            $html .= "</select>";
        } else {
            $html .= "<input type=\"text\" name=\"{$slug}\" />";
        }

        $html .= "</td></tr>";
    }

    $html .= '</tbody></table>';

    return $html;
}


    public function searchCatalogByKeywords(){

        $catalogService = (new EbayCatalogService())->searchCatalogByKeywords('iphone');
        foreach ($catalogService['productSummaries'] ?? [] as $product) {
            echo "<pre>";
            print_r($product);
            echo "</pre>";
            echo "<b>EPID: {$product['epid']} | Title: {$product['title']}</b><br>\n";
        }
    }


    public function searchProductTypes(){

        $productType = (new EbayCatalogService())->searchProductTypes('wireless earbuds');
        foreach ($productTypes['productTypes'] ?? [] as $type) {
        echo "Product Type: {$type['productType']}\n";
        }
    }

    public function testInventory2()
    {
        try {
            $sku = 'TEST_SKU_' . uniqid();

            // Step 1: Create Inventory Item
            $inventoryPayload = [
                'product' => [
                    'title' => 'Test Wireless Mouse',
                    'description' => 'Ergonomic wireless mouse for testing',
                    'aspects' => [
                        'Brand' => ['Logitech'],
                        'Connectivity' => ['Wireless'],
                    ],
                    'imageUrls' => ['https://example.com/test-mouse.jpg'],
                ],
                'availability' => [
                    'shipToLocationAvailability' => [
                        'quantity' => 5
                    ]
                ],
                'condition' => 'NEW'
            ];

            $inventoryService = new InventoryItemService();
            $inventoryResponse = $inventoryService->createItem($sku, $inventoryPayload);

            // Step 2: Create Offer
            $offerPayload = [
                'sku' => $sku,
                'marketplaceId' => 'EBAY_US',
                'format' => 'FIXED_PRICE',
                'listingDescription' => 'Test listing for wireless mouse',
                'availableQuantity' => 5,
                'pricingSummary' => [
                    'price' => [
                        'value' => '999.00',
                        'currency' => 'USD'
                    ]
                ],
                'categoryId' => '12345', // Replace with valid category ID
                'listingPolicies' => [
                    'paymentPolicyId' => 'PAYID123',     // Replace with your actual policy IDs
                    'returnPolicyId' => 'RETID123',
                    'fulfillmentPolicyId' => 'SHIPID123'
                ]
            ];

            $offerService = new OfferService();
            $offerResponse = $offerService->createOffer($offerPayload);

            // Step 3: Publish Offer
            $offerId = $offerResponse['offerId'] ?? null;

            if (!$offerId) {
                throw new \Exception('Offer ID not returned');
            }

            $publishResponse = $offerService->publishOffer($offerId);

            // Step 4: Return all responses
            return response()->json([
                'sku' => $sku,
                'inventory' => $inventoryResponse,
                'offer' => $offerResponse,
                'publish' => $publishResponse
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Listing test failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function testInventory1()
{
    // Step 1: Prepare Basic Auth header
    $clientId = env('EBAY_APP_ID');       // ← Your App ID
    $clientSecret = env('EBAY_CERT_ID');  // ← Your Cert ID
    $refreshToken = env('EBAY_REFRESH_TOKEN');

    $basicAuth = base64_encode("{$clientId}:{$clientSecret}");

    // Step 2: Request access token using refresh token
    $tokenResponse = Http::withoutVerifying()
        ->withHeaders([
            'Authorization' => 'Basic ' . $basicAuth,
            'Content-Type' => 'application/x-www-form-urlencoded',
        ])
        ->asForm()
        ->post('https://api.ebay.com/identity/v1/oauth2/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
            'scope' => 'https://api.ebay.com/oauth/api_scope/sell.inventory',
        ]);

    if (!$tokenResponse->ok()) {
        return response()->json([
            'error' => 'Failed to get access token',
            'details' => $tokenResponse->json()
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse['access_token'];

    // Step 3: Make a test call to Inventory API
    $inventoryResponse = Http::withoutVerifying()
        ->withToken($accessToken)
        ->get('https://api.ebay.com/sell/inventory/v1/inventory_item');

    if (!$inventoryResponse->ok()) {
        return response()->json([
            'error' => 'Inventory API call failed',
            'details' => $inventoryResponse->json()
        ], $inventoryResponse->status());
    }

    // Step 4: Return inventory data
    return response()->json([
        'message' => 'Inventory API call successful',
        'data' => $inventoryResponse->json()
    ]);
}


public function renderAspectFormx(array $aspects): string
{  $html = '<form method="POST"><table border="1" cellpadding="8" cellspacing="0">';
    $html .= '<thead><tr>
                <th>Aspect Name</th>
                <th>Required</th>
                <th>Usage</th>
                <th>Mode</th>
                <th>Values</th>
              </tr></thead><tbody>';

    foreach ($aspects as $aspect) {
        $name = $aspect['localizedAspectName'] ?? '—';
        $required = !empty($aspect['aspectConstraint']['aspectRequired']) ? 'Yes' : 'No';
        $usage = $aspect['aspectConstraint']['aspectUsage'] ?? '—';
        $mode = $aspect['aspectConstraint']['aspectMode'] ?? '—';
        $slug = Str::slug($name);

        // Build options safely
        $options = collect($aspect['aspectValues'] ?? [])
            ->filter(fn($v) => isset($v['value']))
            ->mapWithKeys(fn($v) => [
                $v['value'] => $v['localizedValue'] ?? $v['value']
            ])
            ->toArray();

        // Autopopulate default value
        $default = old($slug) ?? array_key_first($options) ?? ($aspect['examples'][0] ?? '');

        $html .= "<tr>
                    <td>" . e($name) . "</td>
                    <td>{$required}</td>
                    <td>{$usage}</td>
                    <td>{$mode}</td>
                    <td>";

        // SELECTION_ONLY → dropdown
        if ($mode == 'SELECTION_ONLY' && !empty($options)) {
            $html .= "<select name=\"{$slug}\" " . ($required === 'Yes' ? 'required' : '') . ">";
            foreach ($options as $value => $label) {
                $selected = ($default === $value) ? 'selected' : '';
                $html .= "<option value=\"" . e($value) . "\" {$selected}>" . e($label) . "</option>";
            }
            $html .= "</select>";
        }

        // FREE_TEXT with values → autocomplete
        elseif ($mode == 'FREE_TEXT' && !empty($options)) {
            $listId = 'list_' . $slug;
            $html .= "<input type=\"text\" name=\"{$slug}\" list=\"{$listId}\" listy2=\"{$listId}\" value=\"" . e($default) . "\" " . ($required === 'Yes' ? 'required' : '') . "/>";
            $html .= "<datalist id=\"{$listId}\">";
            foreach ($options as $value => $label) {
                $html .= "<option value=\"" . e($value) . "\">" . e($label) . "</option>";
            }
            $html .= "</datalist>";
        }

        // FREE_TEXT without values → plain input
        elseif ($mode == 'FREE_TEXT' && empty($options)) {
            $listId = 'list_' . $slug;
            $html .= "<input type=\"text\" name=\"{$slug}\" value=\"" . e($default) . "\" " . ($required === 'Yes' ? 'required' : '') . "listy2=\"{$listId}\" />";
            $html .= "<datalist id=\"{$listId}\">";
            foreach ($options as $value => $label) {
                $html .= "<option value=\"" . e($value) . "\">" . e($label) . "</option>";
            }
            $html .= "</datalist>";
        }

        $html .= "</td></tr>";
    }

    $html .= '</tbody></table><br><button type="submit">Submit</button></form>';
    return $html;


}



}
