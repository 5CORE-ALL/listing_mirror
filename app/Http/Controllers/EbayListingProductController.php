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
// return $item_aspects['aspects'];
 $form=$this->renderAspectTable1($item_aspects['aspects']);
  return response($form);
// return $item_aspects;

// $listingRules=$service->getListingStructurePolicies($categoryId);
// return $listingRules['listingStructurePolicies'];
}

    public function submitListing(Request $request){
        $service = new EbayCatalogService();
        $item_aspects= $service->getItemAspects($request->categoryId);

$aspects = array_map(function ($aspect) {
    return [
        'key' => $aspect['localizedAspectName'],
        'slug' => Str::slug($aspect['localizedAspectName'])
    ];
}, $item_aspects['aspects']);

$pAspects = [];

foreach ($aspects as $aspect) {
    $value = $request->input($aspect['slug']);

    if (!empty($value)) {
        // eBay expects values as arrays
        $pAspects[$aspect['key']] = is_array($value) ? $value : [$value];
    }
}

$images=explode(',',$request->images[0]);

$imagesurl_controller = new AizUploadController();
                $imagesUrl=$imagesurl_controller->get_files_url($images);
                $urls[]=array_column($imagesUrl, 'file_name');
 
 
        $product=[
            'sku'=>$request->sku,
            'product'=>[
                'title'=>$request->title,
                'description'=>$request->description,
                'brand'=>$request->brand??$request->brand_custom,
                'aspects'=>$pAspects,
                //  'mpn' => $request->mpn ?? null,
            'imageUrls' => $urls[0],
        ],
        'condition' => $request->condition ?? 'NEW',
        'availability' => [
            'shipToLocationAvailability' => [
                'quantity' => $request->quantity
            ]
        ],
        'categoryId' => $request->categoryId

        ];


        $result=$service->pushToEbay($product);
        dd($result);
    }

    public function mapAspects(array $attributes): array
{
    $aspects = [];

    foreach ($attributes as $key => $value) {
        // eBay expects aspects as arrays
        $aspects[$key] = is_array($value) ? $value : [$value];
    }

    return $aspects;
}

public function verifyListingShow(){
 return view('backend.product.products.Ebay.verify_listing');
}

public function verifyListing(Request $request){
    $sku=$request->sku;
 $service = new EbayCatalogService();
  $verifyListing= $service->verifyListing($sku);
  dd($verifyListing);
}


public function renderAspectTable1(array $aspects): string
{
    $html = '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    $html .= '<thead><tr>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Aspect Name</th>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Required</th>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Usage</th>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Mode</th>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Cardinality</th>
                <th style="background-color: #f5f5f5; padding: 12px; text-align: left;">Values / Input</th>
              </tr></thead><tbody>';

    foreach ($aspects as $aspect) {
        $name = $aspect['localizedAspectName'] ?? '—';
        $constraint = $aspect['aspectConstraint'] ?? [];
        $required = !empty($constraint['aspectRequired']) ? 'Yes' : 'No';
        $usage = $constraint['aspectUsage'] ?? '—';
        $mode = $constraint['aspectMode'] ?? '—';
        $cardinality = $constraint['itemToAspectCardinality'] ?? '—';
        $slug = Str::slug($name);
        $aspectValues = $aspect['aspectValues'] ?? [];

        $html .= "<tr>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'><strong>{$name}</strong></td>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'>{$required}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'>{$usage}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'>{$mode}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'>{$cardinality}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #ddd;'>";

        // Handle different input types based on mode and cardinality
        if ($mode === 'SELECTION_ONLY' && !empty($aspectValues)) {
            // SELECTION_ONLY mode - show dropdown
            $isMultiple = $cardinality === 'MULTI' ? 'multiple' : '';
            $html .= "<select name=\"{$slug}[]\" {$isMultiple} style='width: 100%; padding: 6px;'>";

            // Add empty option for single select
            if ($cardinality === 'SINGLE') {
                $html .= "<option value=''>-- Select --</option>";
            }

            foreach ($aspectValues as $value) {
                $val = $value['localizedValue'] ?? '';
                $html .= "<option value=\"{$val}\">{$val}</option>";
            }
            $html .= "</select>";

        } elseif (!empty($aspectValues)) {
            // FREE_TEXT mode with suggested values - show checkboxes for MULTI, radio for SINGLE
            if ($cardinality === 'MULTI') {
                foreach ($aspectValues as $value) {
                    $val = $value['localizedValue'] ?? '';
                    $html .= "<div style='margin: 4px 0;'>
                                <input type='checkbox' name=\"{$slug}[]\" value=\"{$val}\" id=\"{$slug}_{$val}\">
                                <label for=\"{$slug}_{$val}\" style='margin-left: 5px;'>{$val}</label>
                              </div>";
                }
                // Add custom input for additional values
                $html .= "<input type='text' name=\"{$slug}_custom[]\" placeholder='Add custom value' style='width: 100%; margin-top: 5px; padding: 4px;'>";
            } else {
                foreach ($aspectValues as $value) {
                    $val = $value['localizedValue'] ?? '';
                    $html .= "<div style='margin: 4px 0;'>
                                <input type='radio' name=\"{$slug}\" value=\"{$val}\" id=\"{$slug}_{$val}\">
                                <label for=\"{$slug}_{$val}\" style='margin-left: 5px;'>{$val}</label>
                              </div>";
                }
                // Add custom input for additional value
                $html .= "<input type='text' name=\"{$slug}_custom\" placeholder='Or enter custom value' style='width: 100%; margin-top: 5px; padding: 4px;'>";
            }
        } else {
            // FREE_TEXT mode without predefined values - simple text input
            if ($cardinality === 'MULTI') {
                $html .= "<textarea name=\"{$slug}[]\" placeholder='Enter values (one per line)' style='width: 100%; height: 60px; padding: 6px;'></textarea>";
                $html .= "<small style='color: #666;'>Enter multiple values, one per line</small>";
            } else {
                $html .= "<input type='text' name=\"{$slug}\" style='width: 100%; padding: 6px;'>";
            }
        }

        $html .= "</td></tr>";
    }

    $html .= '</tbody></table>';

    return $html;
}

    public function renderAspectTable11(array $aspects): string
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
