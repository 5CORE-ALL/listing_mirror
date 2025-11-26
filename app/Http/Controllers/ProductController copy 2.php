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
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_products(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $type = 'In House';
        $col_name = null;
        $query = null;
        $sort_search = null;

        $products = Product::where('added_by', 'admin')->where('auction_product', 0)->where('wholesale_product', 0);

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }
        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $products
                ->where('name', 'like', '%' . $sort_search . '%')
                ->orWhereHas('stocks', function ($q) use ($sort_search) {
                    $q->where('sku', 'like', '%' . $sort_search . '%');
                });
        }

        $products = $products->where('digital', 0)->orderBy('created_at', 'desc')->paginate(15);

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function seller_products(Request $request, $product_type)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        $products = Product::where('added_by', 'seller')->where('auction_product', 0)->where('wholesale_product', 0);
        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
            $seller_id = $request->user_id;
        }
        if ($request->search != null) {
            $products = $products
                ->where('name', 'like', '%' . $request->search . '%');
            $sort_search = $request->search;
        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }
        $products = $product_type == 'physical' ? $products->where('digital', 0) : $products->where('digital', 1);
        $products = $products->orderBy('created_at', 'desc')->paginate(15);
        $type = 'Seller';

        if ($product_type == 'digital') {
            return view('backend.product.digital_products.index', compact('products', 'sort_search', 'type'));
        }
        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'seller_id', 'sort_search'));
    }

    public function all_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        $products = Product::where('auction_product', 0)->where('wholesale_product', 0);
        if (get_setting('vendor_system_activation') != 1) {
            $products = $products->where('added_by', 'admin');
        }
        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
            $seller_id = $request->user_id;
        }
        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $products
                ->where('name', 'like', '%' . $sort_search . '%')
                ->orWhereHas('stocks', function ($q) use ($sort_search) {
                    $q->where('sku', 'like', '%' . $sort_search . '%');
                });
        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }

        $products = $products->orderBy('created_at', 'desc')->paginate(15);
        $type = 'All';
        $channels = ListingMarketplace::where('status', 1)->get();

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'seller_id', 'sort_search', 'channels'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */



private function extractMatchingSchemaTree($fullSchema, $existingData) {
    $result = [];
    
    // Copy top-level schema metadata
    foreach (['title', 'description', 'type', '$defs'] as $key) {
        if (isset($fullSchema[$key])) {
            $result[$key] = $fullSchema[$key];
        }
    }
    
    // Handle properties recursively
    if (isset($fullSchema['properties']) && is_array($existingData)) {
        $result['properties'] = [];
        
        foreach ($fullSchema['properties'] as $propertyName => $propertySchema) {
            if (array_key_exists($propertyName, $existingData)) {
                $result['properties'][$propertyName] = $this->extractMatchingPropertySchema(
                    $propertySchema, 
                    $existingData[$propertyName]
                );
            }
        }
    }    
    
    return $result;
}

private function extractMatchingPropertySchema($propertySchema, $existingValue) {
    $result = [];
    
    // Copy basic property metadata
    foreach (['title', 'description', 'type', 'format', 'enum', 'enumNames', 'required', 'minItems', 'maxItems'] as $key) {
        if (isset($propertySchema[$key])) {
            $result[$key] = $propertySchema[$key];
        }
    }
    
    // Handle nested objects
    if (($propertySchema['type'] ?? '') === 'object' && 
        isset($propertySchema['properties']) && 
        is_array($existingValue)) {
        
        $result['properties'] = [];
        
        foreach ($propertySchema['properties'] as $nestedPropName => $nestedPropSchema) {
            if (array_key_exists($nestedPropName, $existingValue)) {
                $result['properties'][$nestedPropName] = $this->extractMatchingPropertySchema(
                    $nestedPropSchema, 
                    $existingValue[$nestedPropName]
                );
            }
        }
        
        if (isset($propertySchema['additionalProperties'])) {
            $result['additionalProperties'] = $propertySchema['additionalProperties'];
        }
    }
    // Handle arrays of objects (like purchasable_offer, our_price, etc.)
    elseif (($propertySchema['type'] ?? '') === 'array' && 
            isset($propertySchema['items']) && 
            is_array($existingValue) && 
            !empty($existingValue)) {
        
        // Use the first item as template for schema structure
        $firstItem = $existingValue[0] ?? [];
        $result['items'] = $this->extractMatchingPropertySchema($propertySchema['items'], $firstItem);
    }
    // Handle simple arrays (like bullet_point)
    elseif (($propertySchema['type'] ?? '') === 'array' && 
            is_array($existingValue)) {
        
        if (isset($propertySchema['items'])) {
            $result['items'] = $propertySchema['items'];
        }
    }
    
    return $result;
}


private function applyFieldCustomizations($schema)
{
    $fieldsToRemove = [
        'fulfillment_availability.items.properties' => [
            'restock_date',
            'is_inventory_available',
            'lead_time_to_ship_max_days',
        ],
        'purchasable_offer.items.properties' => [
            'restock_date',
            'is_inventory_available',
        ]
    ];

    foreach ($fieldsToRemove as $path => $fields) {
        $this->removeFieldsFromPath($schema, $path, $fields);
    }

    return $schema;
}

private function removeFieldsFromPath(&$schema, $path, $fields)
{
    $pathParts = explode('.', $path);
    $current = &$schema;
    
    foreach ($pathParts as $part) {
        if (isset($current[$part])) {
            $current = &$current[$part];
        } else {
            return; // Path doesn't exist
        }
    }
    
    foreach ($fields as $field) {
        unset($current[$field]);
    }
}

  public function create()
{
    CoreComponentRepository::initializeCache();

    $categories = Category::where('parent_id', 0)
        ->where('digital', 0)
        ->with('childrenCategories')
        ->get();

    $amazon = new AmazonProductService();
    $productTypes='MICROPHONE_STAND';
    // $productTypes = 'MICROPHONE';
    $schemaJson = $amazon->getschemaByProductType($productTypes);
    $schemaJson=json_decode($schemaJson['schema_definition'],true);    
    $required= $schemaJson['required'];    
    
    $requiredProperties = [];
    $allProperties = $schemaJson['properties'] ?? [];
    foreach ($required as $requiredField) {
        if (isset($allProperties[$requiredField])) { $requiredProperties[$requiredField] = $allProperties[$requiredField]; }
    }
    
    $allpayload = $this->buildPayload($requiredProperties);
    $issues = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productTypes, $allpayload);
    
    $attributes = collect($issues['issues'])->flatMap(fn($issue) => $issue['attributeNames'] ?? [])->unique()->values();
    foreach ($attributes as $orequiredField) {
        if (isset($allProperties[$orequiredField])) {
            $requiredProperties[$orequiredField] = $allProperties[$orequiredField];
        }
    }

    $requiredProperties['main_offer_image_locator']=$allProperties['main_offer_image_locator'];
    $requiredProperties['fulfillment_availability']=$allProperties['fulfillment_availability'];
    $requiredProperties['purchasable_offer']=$allProperties['purchasable_offer'];
    

// Build the filtered schema with only required fields
$result = [
    'type' => $schemaJson['type'] ?? 'object',
    'required' => $required,
    'properties' => $requiredProperties
];

// // Copy other schema metadata if needed
if (isset($schemaJson['$schema'])) {
    $result['$schema'] = $schemaJson['$schema'];
}
if (isset($schemaJson['title'])) {
    $result['title'] = $schemaJson['title'];
}
if (isset($schemaJson['description'])) {
    $result['description'] = $schemaJson['description'];
}

$schema = $result;

$fieldsToRemove = [
    'restock_date',
    'is_inventory_available',
    // 'fulfillment_channel_code',
    'lead_time_to_ship_max_days',
];

foreach ($fieldsToRemove as $field) {
    unset($schema['properties']['fulfillment_availability']['items']['properties'][$field]);
}

$fieldsToRemove2 = [
  'end_at',
'audience',
'currency',
'start_at',
'map_price',
'discounted_price',
'quantity_discount_plan',
'variable_weight_based_price',
'maximum_seller_allowed_price',
'minimum_seller_allowed_price',
'automated_pricing_merchandising_rule_plan'
];
foreach ($fieldsToRemove2 as $field) {
    unset($schema['properties']['purchasable_offer']['items']['properties'][$field]);
}


// dd($schema['properties']);
// dd($schema['properties']['fulfillment_availability']);
// dd($schema['properties']['fulfillment_availability']['items']['properties']['is_inventory_available']);
// dd($schema['properties']['fulfillment_availability']['items']['properties']['fulfillment_channel_code']);
// dd($schema['properties']['fulfillment_availability']['items']['properties']['lead_time_to_ship_max_days']);
    return view('backend.product.products.create', compact('categories', 'schema','productTypes'));
}

private function buildPayload(array $schemaJson): array
{
    $extractEnumValue = function (array $def) {
        $first = $def['enum'][0] ?? null;
        $labels = $def['enumNames'] ?? $def['enum'];
        $label = $labels[0] ?? ucfirst((string) $first);

        return [
            'value' => $first,
            'label' => $label
        ];
    };

    $extractPrimitive = function (array $def, string $key) {
        return $def['examples'][0] ?? "{$key}_value";
    };

    // 🔑 Recursive node builder
    $buildNode = function (string $key, array $def) use (&$buildNode, $extractEnumValue, $extractPrimitive) {
        $type = $def['type'] ?? 'string';

        // If enum → return only value/label (no selectors for enums)
        if (isset($def['enum'])) {
            return $extractEnumValue($def);
        }

        // Object
        if ($type === 'object') {
            $node = [];
            $requiredKeys = $def['required'] ?? [];
            $props = $def['properties'] ?? [];

            foreach ($requiredKeys as $childKey) {
                if (isset($props[$childKey])) {
                    $node[$childKey] = $buildNode($childKey, $props[$childKey]);
                } else {
                    $node[$childKey] = "{$key}_{$childKey}";
                }
            }

            // Add selectors (only for objects, not enums)
            foreach ($def['selectors'] ?? [] as $selector) {
                $node[$selector] = match ($selector) {
                    'marketplace_id' => 'ATVPDKIKX0DER',
                    'language_tag'   => 'en_US',
                    default          => "{$key}_{$selector}"
                };
            }

            return $node;
        }

        // Array
        if ($type === 'array') {
            $items = $def['items'] ?? [];
            if (($items['type'] ?? '') === 'object') {
                $entry = $buildNode($key, $items);
                $count = $def['minItems'] ?? 1;
                return array_fill(0, $count, $entry);
            } else {
                return $items['examples'] ?? [$extractPrimitive($items, $key)];
            }
        }

        // Fallback primitives
        return match ($type) {
            'string'  => $extractPrimitive($def, $key),
            'number'  => 1.0,
            'integer' => 10,
            'boolean' => false,
            default   => "{$key}_value"
        };
    };

    // Top-level
    $payload = [];
    foreach ($schemaJson as $attribute => $def) {
        $payload[$attribute] = $buildNode($attribute, $def);
    }

    return $payload;
}

protected function resolveAllOf(array $schema): array
{
    if (!isset($schema['allOf'])) {
        return $schema;
    }

    $resolved = [
        'properties' => [],
        'required' => []
    ];

    foreach ($schema['allOf'] as $subSchema) {
        $subResolved = $this->resolveAllOf($subSchema);

        $resolved['properties'] = array_merge(
            $resolved['properties'],
            $subResolved['properties'] ?? []
        );

        $resolved['required'] = array_merge(
            $resolved['required'],
            $subResolved['required'] ?? []
        );
    }

    return $resolved;
}

protected function getDummyValue(array $definition)
{
    $type = $definition['type'] ?? 'string';

    if (isset($definition['enum'])) {
        return $definition['enum'][0]; // pick first valid enum
    }

    switch ($type) {
        case 'string':
            return $definition['examples'][0] ?? 'Example Text';
        case 'boolean':
            return true;
        case 'number':
        case 'integer':
            return 1;
        case 'array':
            $items = $definition['items']['properties'] ?? [];
            $entry = [];

            if (isset($items['value'])) {
                $entry['value'] = $items['value']['examples'][0] ?? 'Example Value';
            }

            if (isset($items['language_tag'])) {
                $entry['language_tag'] = 'en-US';
            }

            return [$entry];
        case 'object':
            $obj = [];
            foreach ($definition['properties'] ?? [] as $key => $propDef) {
                $obj[$key] = $this->getDummyValue($propDef);
            }
            return $obj;
        default:
            return 'Unknown';
    }
}

    public function create1()
    {
        CoreComponentRepository::initializeCache();

        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();
            $productTypes = ProductTypeSchema::all()->pluck('schema_definition', 'product_type');
            // $selectedType = $request->input('product_type')='GUITARS';
            $selectedType = 'GUITARS';
            $schema = $selectedType ? app(SchemaFetcherService::class)->getSchema($selectedType) : null;
            $dummyPayload = []; // or partial payload
$validator = new jsonValidator();
$validator->validate((object)$dummyPayload, (object) $schema);

$validFields = [];
foreach ($schema['properties'] as $field => $def) {
    $testPayload = [$field => getDummyValue($def)];
    $validator->validate((object)$testPayload, (object)$schema);
    if ($validator->isValid()) {
        $validFields[] = $field;
    }
}
dd($validFields);

        return view('backend.product.products.create', compact('categories','productTypes', 'schema', 'selectedType'));
    }

    public function add_more_choice_option(Request $request)
    {
        $all_attribute_values = AttributeValue::with('attribute')->where('attribute_id', $request->attribute_id)->get();

        $html = '';

        foreach ($all_attribute_values as $row) {
            $html .= '<option value="' . $row->value . '">' . $row->value . '</option>';
        }

        echo json_encode($html);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
      
        $product = $this->productService->store($request->except([
            '_token',
            // 'sku',
            'choice',
            'tax_id',
            'tax',
            'tax_type',
            'flash_deal_id',
            'flash_discount',
            'flash_discount_type'
        ]));
        $request->merge(['product_id' => $product->id]);

        //Product categories
        $product->categories()->attach($request->category_ids);

        //VAT & Tax
        if ($request->tax_id) {
            $this->productTaxService->store($request->only([
                'tax_id',
                'tax',
                'tax_type',
                'product_id'
            ]));
        }

        //Flash Deal
        $this->productFlashDealService->store($request->only([
            'flash_deal_id',
            'flash_discount',
            'flash_discount_type'
        ]), $product);

        //Product Stock
        $this->productStockService->store($request->only([
            'colors_active',
            'colors',
            'choice_no',
            'unit_price',
            'sku',
            'current_stock',
            'product_id'
        ]), $product);

        // Frequently Bought Products
        $this->frequentlyBoughtProductService->store($request->only([
            'product_id',
            'frequently_bought_selection_type',
            'fq_bought_product_ids',
            'fq_bought_product_category_id'
        ]));

        // Product Translations
        $request->merge(['lang' => env('DEFAULT_LANGUAGE')]);
        ProductTranslation::create($request->only([
            'lang',
            'name',
            'unit',
            'description',
            'product_id'
        ]));

        flash(translate('Product has been inserted successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return redirect()->route('products.admin');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin_product_edit(Request $request, $id)
    {
        CoreComponentRepository::initializeCache();

        $product = Product::findOrFail($id);
        if ($product->digital == 1) {
            return redirect('admin/digitalproducts/' . $id . '/edit');
        }

        $lang = $request->lang;
        $tags = json_decode($product->tags);
        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();
        return view('backend.product.products.edit', compact('product', 'categories', 'tags', 'lang'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function seller_product_edit(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->digital == 1) {
            return redirect('digitalproducts/' . $id . '/edit');
        }
        $lang = $request->lang;
        $tags = json_decode($product->tags);
        // $categories = Category::all();
        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();

        return view('backend.product.products.edit', compact('product', 'categories', 'tags', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, Product $product)
    {

        //Product
        $product = $this->productService->update($request->except([
            '_token',
            'choice',
            'tax_id',
            'tax',
            'tax_type',
            'flash_deal_id',
            'flash_discount',
            'flash_discount_type',

        ]), $product);

        $request->merge(['product_id' => $product->id]);

        //Product categories
        $product->categories()->sync($request->category_ids);


        //Product Stock
        $product->stocks()->delete();
        $this->productStockService->store($request->only([
            'colors_active',
            'colors',
            'choice_no',
            'unit_price',
            'sku',
            'current_stock',
            'product_id'
        ]), $product);

        //Flash Deal
        $this->productFlashDealService->store($request->only([
            'flash_deal_id',
            'flash_discount',
            'flash_discount_type'
        ]), $product);

        //VAT & Tax
        if ($request->tax_id) {
            $product->taxes()->delete();
            $this->productTaxService->store($request->only([
                'tax_id',
                'tax',
                'tax_type',
                'product_id'
            ]));
        }

        // Frequently Bought Products
        $product->frequently_bought_products()->delete();
        $this->frequentlyBoughtProductService->store($request->only([
            'product_id',
            'frequently_bought_selection_type',
            'fq_bought_product_ids',
            'fq_bought_product_category_id'
        ]));

        // Product Translations
        ProductTranslation::updateOrCreate(
            $request->only([
                'lang',
                'product_id'
            ]),
            $request->only([
                'name',
                'unit',
                'description'
            ])
        );

        flash(translate('Product has been updated successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        if ($request->has('tab') && $request->tab != null) {
            return Redirect::to(URL::previous() . "#" . $request->tab);
        }
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->product_translations()->delete();
        $product->categories()->detach();
        $product->stocks()->delete();
        $product->taxes()->delete();
        $product->frequently_bought_products()->delete();
        $product->last_viewed_products()->delete();
        $product->flash_deal_products()->delete();
        deleteProductReview($product);
        if (Product::destroy($id)) {
            Cart::where('product_id', $id)->delete();
            Wishlist::where('product_id', $id)->delete();

            flash(translate('Product has been deleted successfully'))->success();

            Artisan::call('view:clear');
            Artisan::call('cache:clear');

            return back();
        } else {
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    public function bulk_product_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $product_id) {
                $this->destroy($product_id);
            }
        }

        return 1;
    }

    /**
     * Duplicates the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function duplicate(Request $request, $id)
    {
        $product = Product::find($id);

        //Product
        $product_new = $this->productService->product_duplicate_store($product);

        //Product Stock
        $this->productStockService->product_duplicate_store($product->stocks, $product_new);

        //VAT & Tax
        $this->productTaxService->product_duplicate_store($product->taxes, $product_new);

        // Product Categories
        foreach ($product->product_categories as $product_category) {
            ProductCategory::insert([
                'product_id' => $product_new->id,
                'category_id' => $product_category->category_id,
            ]);
        }

        // Frequently Bought Products
        $this->frequentlyBoughtProductService->product_duplicate_store($product->frequently_bought_products, $product_new);

        flash(translate('Product has been duplicated successfully'))->success();
        if ($request->type == 'In House')
            return redirect()->route('products.admin');
        elseif ($request->type == 'Seller')
            return redirect()->route('products.seller');
        elseif ($request->type == 'All')
            return redirect()->route('products.all');
    }

    public function get_products_by_brand(Request $request)
    {
        $products = Product::where('brand_id', $request->brand_id)->get();
        return view('partials.product_select', compact('products'));
    }

    public function updateTodaysDeal(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->todays_deal = $request->status;
        $product->save();
        Cache::forget('todays_deal_products');
        return 1;
    }

    public function updatePublished(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->published = $request->status;

        if ($product->added_by == 'seller' && addon_is_activated('seller_subscription') && $request->status == 1) {
            $shop = $product->user->shop;
            if (
                $shop->package_invalid_at == null
                || Carbon::now()->diffInDays(Carbon::parse($shop->package_invalid_at), false) < 0
                || $shop->product_upload_limit <= $shop->user->products()->where('published', 1)->count()
            ) {
                return 0;
            }
        }

        $product->save();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        return 1;
    }

    public function updateProductApproval(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->approved = $request->approved;

        if ($product->added_by == 'seller' && addon_is_activated('seller_subscription')) {
            $shop = $product->user->shop;
            if (
                $shop->package_invalid_at == null
                || Carbon::now()->diffInDays(Carbon::parse($shop->package_invalid_at), false) < 0
                || $shop->product_upload_limit <= $shop->user->products()->where('published', 1)->count()
            ) {
                return 0;
            }
        }

        $product->save();

        $users                  = User::findMany($product->user_id);
        $data = array();
        $data['product_type']   = $product->digital ==  0 ? 'physical' : 'digital';
        $data['status']         = $request->approved == 1 ? 'approved' : 'rejected';
        $data['product']        = $product;
        $data['notification_type_id'] = get_notification_type('seller_product_approved', 'type')->id;
        Notification::send($users, new ShopProductNotification($data));

        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        return 1;
    }

    public function updateFeatured(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->featured = $request->status;
        if ($product->save()) {
            Artisan::call('view:clear');
            Artisan::call('cache:clear');
            return 1;
        }
        return 0;
    }

    public function sku_combination(Request $request)
    {
        $options = array();
        if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
            $colors_active = 1;
            array_push($options, $request->colors);
        } else {
            $colors_active = 0;
        }

        $unit_price = $request->unit_price;
        $product_name = $request->name;

        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                if (isset($request[$name])) {
                    $data = array();
                    foreach ($request[$name] as $key => $item) {
                        // array_push($data, $item->value);
                        array_push($data, $item);
                    }
                    array_push($options, $data);
                }
            }
        }

        $combinations = (new CombinationService())->generate_combination($options);
        return view('backend.product.products.sku_combinations', compact('combinations', 'unit_price', 'colors_active', 'product_name'));
    }

    public function sku_combination_edit(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $options = array();
        if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
            $colors_active = 1;
            array_push($options, $request->colors);
        } else {
            $colors_active = 0;
        }

        $product_name = $request->name;
        $unit_price = $request->unit_price;

        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                if (isset($request[$name])) {
                    $data = array();
                    foreach ($request[$name] as $key => $item) {
                        // array_push($data, $item->value);
                        array_push($data, $item);
                    }
                    array_push($options, $data);
                }
            }
        }

        $combinations = (new CombinationService())->generate_combination($options);
        return view('backend.product.products.sku_combinations_edit', compact('combinations', 'unit_price', 'colors_active', 'product_name', 'product'));
    }

    public function product_search(Request $request)
    {
        $products = $this->productService->product_search($request->except(['_token']));
        return view('partials.product.product_search', compact('products'));
    }

    public function get_selected_products(Request $request)
    {
        $products = product::whereIn('id', $request->product_ids)->get();
        return  view('partials.product.frequently_bought_selected_product', compact('products'));
    }

    public function setProductDiscount(Request $request)
    {
        return $this->productService->setCategoryWiseDiscount($request->except(['_token']));
    }

    public function bulkProductListing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productids' => 'required|string', // Expecting comma-separated IDs
            'channels'   => 'required|array',  // Expecting an array of channel names
            'channels.*' => 'string|distinct', // Each channel should be a string and unique
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $productIds = array_filter(array_map('trim', explode(',', $request->input('productids'))));
        $channels = ListingMarketplace::whereIn('id',$request->input('channels'))->get()->pluck('channel_name');
        foreach ($channels as $channel) {
            foreach ($productIds as $productId) {
                dispatch(new CreateAmazonDraftListingJob($productId, $channel));
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Jobs dispatched successfully', 'count' => count($productIds) * count($channels)]);
    }


}