<?php

namespace App\Http\Controllers;

use AizPackages\CombinationGenerate\Services\CombinationService;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductAmazonAttribute;
use App\Models\ProductTranslation;
use App\Models\Category;
use App\Models\AttributeValue;
use App\Models\Cart;
use App\Models\ListingMarketplace;
use App\Models\ProductCategory;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\User;
use App\Models\ProductTypeSchema;


use App\Notifications\ShopProductNotification;
use Carbon\Carbon;
use CoreComponentRepository;
use Artisan;
use Cache;
use App\Services\ProductService;
use App\Services\ProductTaxService;
use App\Services\ProductFlashDealService;
use App\Services\ProductStockService;
use App\Services\FrequentlyBoughtProductService;
use App\Services\Amazon\SchemaFetcherService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;

use App\Jobs\CreateAmazonDraftListingJob;
use Validator;
use JsonSchema\Validator as jsonValidator;
use JsonSchema\Constraints\Constraint;
use App\Services\Amazon\AmazonSchemaFetcher;
use App\Services\Amazon\AmazonSchemaValidator;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Services\Amazon\AmazonProductService;
use App\Services\Amazon\EnhancedSchemaProcessor;

use App\Models\MarketplaceListingStatus;

class ProductController extends Controller
{
    protected $productService;
    protected $productTaxService;
    protected $productFlashDealService;
    protected $productStockService;
    protected $frequentlyBoughtProductService;

    public function __construct(
        ProductService $productService,
        ProductTaxService $productTaxService,
        ProductFlashDealService $productFlashDealService,
        ProductStockService $productStockService,
        FrequentlyBoughtProductService $frequentlyBoughtProductService
    ) {
        $this->productService = $productService;
        $this->productTaxService = $productTaxService;
        $this->productFlashDealService = $productFlashDealService;
        $this->productStockService = $productStockService;
        $this->frequentlyBoughtProductService = $frequentlyBoughtProductService;

        // Staff Permission Check
        $this->middleware(['permission:add_new_product'])->only('create');
        $this->middleware(['permission:show_all_products'])->only('all_products');
        $this->middleware(['permission:show_in_house_products'])->only('admin_products');
        $this->middleware(['permission:show_seller_products'])->only('seller_products');
        $this->middleware(['permission:product_edit'])->only('admin_product_edit', 'seller_product_edit');
        $this->middleware(['permission:product_duplicate'])->only('duplicate');
        $this->middleware(['permission:product_delete'])->only('destroy');
        $this->middleware(['permission:set_category_wise_discount'])->only('categoriesWiseProductDiscount');
    }
   


    public function all_products(Request $request)
    {        
        $products = Product::orderBy('created_at', 'desc')->paginate(15);
        $channels = ListingMarketplace::where('status', 1)->get();
        return view('backend.product.products.index', compact('products', 'channels'));
    }


    public function create()
    {
        return view('backend.product.products.create');
    }
    
    public function listOnChannel(Request $request){
        $productId = $request->productid;
        $channel   = $request->channel;
        $getMasterPayload = MarketplaceListingStatus::where('product_id', $productId)->where('status', 'ACCEPTED')->where('marketplace', 'Amazon')->value('payload_data'); 
        $sku=Product::where('id',$productId)->value('sku');
        session([
            'listOnChannel_' . $channel => [
                'payload' => $getMasterPayload,
                'sku' => $sku
            ]
        ]);
        if($channel=='Walmart'){return response()->json([ 'redirect_url' => route('liston.wallmart')]);}
        else if($channel=='eBay'){return response()->json([ 'redirect_url' => route('liston.ebay')]);}
        else if($channel=='Shopify'){return response()->json([ 'redirect_url' => route('liston.shopify')]);}
        
    }

    
   


}