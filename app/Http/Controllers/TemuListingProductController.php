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
use App\Services\Temu\TemuApiService;

/*** Controller for managing Ebay listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Ebay's Selling Partner API for product listings.
 ***/

class TemuListingProductController extends Controller
{

    public function create(){
        // $attributes = (new SheinApiService())->getSheinCategorySuggestion('5 Core Drum Throne w Backrest 4" Padded Stool Airlift Adjustable 25" Drummer Chair w Ergonomic Motorcycle Seat Velvet Top Heavy');
        // $categories = (new SheinApiService())->getCategoryTree();
        $categories=(new TemuApiService())->getInventory('5 Core Drum Throne w Backrest 4" Padded Stool Airlift Adjustable 25" Drummer Chair w Ergonomic Motorcycle Seat Velvet Top Heavy');
        dd($categories);
        return view('backend.product.products.Temu.create');
    }

    public function getAttributes(Request $request){
        $productName=$request->productName;
         $attributes = (new SheinApiService())->getSheinCategorySuggestion($productName);
        return $attributes;
    }



}
