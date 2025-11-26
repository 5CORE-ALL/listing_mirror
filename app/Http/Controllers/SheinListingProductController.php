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
use App\Services\Shein\SheinApiService;

/*** Controller for managing Ebay listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Ebay's Selling Partner API for product listings.
 ***/

class SheinListingProductController extends Controller
{

    public function create(){
        // $attributes = (new SheinApiService())->getSheinCategorySuggestion('5 Core Drum Throne w Backrest 4" Padded Stool Airlift Adjustable 25" Drummer Chair w Ergonomic Motorcycle Seat Velvet Top Heavy');
        $categories = (new SheinApiService())->getCategoryTree();
        $brands=(new SheinApiService())->getbrandList();
        $listingSite=(new SheinApiService())->getListingsite();
        return view('backend.product.products.Shein.create',compact('categories','brands','listingSite'));
    }

     public function getcategorySuggestion(Request $request){
        $attributes = (new SheinApiService())->getSheinCategorySuggestion($productName='Drums & Percussion');
        return $attributes;
    }

    public function getAttributes(Request $request){
        $standard=(new SheinApiService())->fieldSpecifications($request->categoryId);
        $attributes = (new SheinApiService())->getCategoryAttributeTemplate($request->producttypeId);
        $form=$this->generateFormfAttribute($attributes);
        ;
        // return $form;
         return response()->json([
            'status' => true,
            'form' => $form,
            'attributes'=>$attributes,
            'standard'=>$standard,
        ]);
    }

   public function generateFormfAttribute($attributes) {
    $form = '';

    foreach ($attributes as $attribute) {
        $attributeType=$attribute['attribute_type'];
        $input = '';
        $attributeName = $attribute['attribute_name'];
        $attributeStatus = '';

        if ($attribute['attribute_status'] == 3) {
            $attributeStatus = 'required="required"';
        }

        $labelShow = '<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" for="' . $attributeName . '">'
                   . $attributeName
                   . ($attribute['attribute_status'] == 3 ? ' <span class="text-danger">*</span>' : '')
                   . '</label>';

        $options = '<option value="">Select</option>';
        if (!empty($attribute['attribute_value_info_list'])) {
            foreach ($attribute['attribute_value_info_list'] as $option) {
                $options .= '<option value="' . $option['attribute_value'] . '">' . $option['attribute_value'] . '</option>';
            }
        }

        switch ($attribute['attribute_mode']) {

              case 0: // Text input
                $input .= '<input class="form-control" type="text" name="' . $attributeName . '" id="' . $attributeName . '" ' . $attributeStatus . '>';
                break;

            case 1: // Text input
                // $input .= '<input class="form-control" type="text" name="' . $attributeName . '" id="' . $attributeName . '" ' . $attributeStatus . '>';
                  $input .= '<select class="select2 form-control aiz-selectpicker" name="' . $attributeName . '" id="' . $attributeName . '" ' . $attributeStatus . ' multiple>'
                        . $options
                        . '</select>';
                break;

            case 2: // Reserved or unused
                $input .= '<!-- Mode 2 not implemented -->';
                break;

            case 3: // Single select
            case 4: // Another select variant
                $input .= '<select class="select2 form-control aiz-selectpicker" name="' . $attributeName . '" id="' . $attributeName . '" ' . $attributeStatus . '>'
                        . $options
                        . '</select>';
                break;

            // case 5: // Multi-select (if needed)
            //     $input .= '<select class="form-control select2 form-control aiz-selectpicker" name="' . $attributeName . '[]" id="' . $attributeName . '" multiple ' . $attributeStatus . '>'
            //             . $options
            //             . '</select>';
            //     break;
        }

        $form .= '<div class="form-group row">' . $labelShow . '<div class="col-xxl-9">' . $input . '</div></div>';
    }

    return $form;
}


public function submitListing(Request $request){
    $category=$request->category_id3;
    $data = $request->except(['_token', '_method','category_id','category_id2','category_id3','category_id4']);
    $data['category_id'] = $category;
    $formSbumit = (new SheinApiService())->publish($data);
    dd($formSbumit);
}

    public function subcategory(Request $request)
{
    $categoryId = $request->categoryId;
    $categories = (new SheinApiService())->getCategoryTree();

    // Recursive function to find category by ID
    $findCategory = function ($nodes) use (&$findCategory, $categoryId) {
        foreach ($nodes as $node) {
            if ($node['category_id'] == $categoryId) {
                return $node;
            }

            if (!empty($node['children'])) {
                $found = $findCategory($node['children']);
                if ($found) return $found;
            }
        }
        return null;
    };

    $result = $findCategory($categories);
    $subcategories = $result['children'] ?? [];

    return response()->json([
        'status' => true,
        'categories' => $subcategories
    ]);
}

    public function subcategory1(Request $request){
        $categoryId=$request->categoryId;
        $categories = (new SheinApiService())->getCategoryTree();
        $collection = collect($categories);
        $result = $collection->firstWhere('category_id', $categoryId);
        $subcategories = $result['children'] ?? [];
        return  response()->json([
                'status'=>true,
                'categories'=>$subcategories
            ]);
    }



}

