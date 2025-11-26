<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplace;
use App\Models\ListingMarketplaceCredentials;
use App\Models\ListingMarketplaceFieldmaster;
use App\Models\ListingMarketplaceSchema;
use App\Models\Upload;
use App\Models\MarketplaceListingStatus;
use Aws\Credentials\Credentials;
use Carbon\Carbon;
use CoreComponentRepository;
use HighsideLabs\LaravelSpApi\SellingPartnerApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Log;
use Psr\Http\Message\RequestInterface;
use SellingPartnerApi\Api\SellersV1Api as SellersApi;
use SellingPartnerApi\ApiException;
use SellingPartnerApi\Enums\Endpoint;

use App\Http\Resources\V2\UploadedFileCollection;
use App\Models\MarketplaceSchema;
use Response;
use Auth;
use Storage;
use Image;

use Illuminate\Support\Facades\Validator as formValidator;
use App\Services\Amazon\AmazonProductService;
use App\Services\Amazon\SchemaValidatorService;
use JsonSchema\SchemaStorage;
use JsonSchema\Constraints\Factory;
use JsonSchema\Constraints\Constraint;

use Illuminate\Support\Arr;



use Opis\JsonSchema\Validator;
use Opis\JsonSchema\Schema;
use Opis\JsonSchema\Loaders\FileLoader;
use Opis\JsonSchema\Resolvers\SchemaResolver;
use Opis\JsonSchema\Loaders\MemoryLoader;
use Opis\JsonSchema\ValidationResult;
use Opis\JsonSchema\Error\ValidationError;
use App\Services\Amazon\SchemaValidationService;


class AmazonListingProductController extends Controller
{

    private $accessKeyId;
    private $secretAccessKey;
    private $refreshToken;
    private $clientId;
    private $clientSecret;
    private $sellerId;
    public $csvData;
    private $summary;

    public function __construct()
    {
        $this->accessKeyId = env('SPAPI_LWA_CLIENT_ID');
        $this->secretAccessKey = env('SPAPI_LWA_CLIENT_SECRET');
        $this->refreshToken = env('SPAPI_LWA_REFRESH_TOKEN');
        $this->clientId = env('SPAPI_LWA_CLIENT_ID');
        $this->clientSecret = env('SPAPI_LWA_CLIENT_SECRET');
        $this->sellerId = env('SPAPI_LWA_SELLER_ID');
    }


 public function findKeyword(Request $request)
{
    $keyword = $request->input('keyword');
    $amazon = new AmazonProductService();
    $productTypesResponse = $amazon->getProductTypeByKeyword($keyword);
    $catalog = $amazon->getCatalogByKeyword($keyword);
    $summary = $catalog['summaries'][0] ?? [];
    // dd($catalog);
    
//     $payload = [
//     'asin' => $catalogItem['asin'] ?? '',
//     'item_name' => $Catalogsummary ['itemName'] ?? '',
//     'brand' => $Catalogsummary ['brand'] ?? '',
//     'manufacturer' => $Catalogsummary ['manufacturer'] ?? '',
//     'model_number' => $Catalogsummary ['modelNumber'] ?? '',
//     'part_number' => $Catalogsummary ['partNumber'] ?? '',
//     'color' => $Catalogsummary ['color'] ?? '',
//     'size' => $Catalogsummary ['size'] ?? '',
//     'package_quantity' => $Catalogsummary ['packageQuantity'] ?? 1,
//     'browse_classification' => $Catalogsummary ['browseClassification']['displayName'] ?? '',
//     'website_display_group' => $Catalogsummary ['websiteDisplayGroupName'] ?? '',
// ];


    $options = [];

    foreach ($productTypesResponse['productTypes'] ?? [] as $type) {
        if (isset($type['name'], $type['displayName'])) {
            $options[] = [
                'value' => $type['name'],
                'label' => $type['displayName']
            ];
        }
    }

    return response()->json([
        'status' => 'success',
        'options' => $options
    ]);
}

public function getSchemabyProductType(Request $request)
{
    $productType = $request->input('productType');
    if (!$productType) {
        return response()->json(['status' => 'error', 'message' => 'Missing productType']);
    }

    $amazon = new AmazonProductService();
    $schemaJson = $amazon->getschemaByProductType($productType);
    $schemaArray = is_string($schemaJson) ? json_decode($schemaJson, true) : $schemaJson;

    if (!is_array($schemaArray) || !isset($schemaArray['type'])) {
        return response()->json(['status' => 'error', 'message' => 'Invalid schema structure']);
    }

    $allpayload = $this->buildPayload($schemaArray);
    $required = $schemaArray['required'] ?? [];
    $payload = array_intersect_key($allpayload, array_flip($required));

    $service = new SchemaValidationService();
    $schemaObject = json_decode(json_encode($schemaArray));
    $result = $service->validateJsonPayload($payload, $schemaObject);

    $issues = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $payload);
    $attributes = collect($issues['issues'])->flatMap(fn($issue) => $issue['attributeNames'] ?? [])->unique()->values();
    $payload1 = array_intersect_key($allpayload, array_flip($attributes->toArray()));
    $mergedPayload = array_merge($payload, $payload1);
    
    $formFields = $this->extractFormFields($schemaArray, $mergedPayload);
    dd($formFields);

    return response()->json([
        'status'     => $result['valid'] ? 'success' : 'error',
        'formdata'   => $formFields,
        'payload'    => $mergedPayload,
        'allpayload' => $allpayload,
        'schema'     => $schemaObject,
        'errors'     => $result['errors'],
    ]);
}

private function buildPayload(array $schemaJson): array
{
    $properties = $schemaJson['properties'] ?? [];

    $extractValidValue = function (array $def, string $key) {
        if (isset($def['enum'])) {
            return in_array('not_applicable', array_map('strtolower', $def['enum']))
                ? 'not_applicable'
                : $def['enum'][0];
        }
        if (isset($def['anyOf'])) {
            foreach ($def['anyOf'] as $option) {
                if (isset($option['enum'])) {
                    return in_array('not_applicable', array_map('strtolower', $option['enum']))
                        ? 'not_applicable'
                        : $option['enum'][0];
                }
            }
        }
        return $def['examples'][0] ?? "{$key}_value";
    };

    $buildAttribute = function (string $attributeName, array $schemaDef) use ($extractValidValue) {
        $attribute = [];

        $items = $schemaDef['items'] ?? [];
        $props = $items['properties'] ?? [];
        $requiredKeys = $items['required'] ?? [];

        foreach ($requiredKeys as $key) {
            $def = $props[$key] ?? [];

            // Special handling for item_package_dimensions
            if ($attributeName === 'item_package_dimensions' && isset($def['properties']['unit'])) {
                $unitDef = $def['properties']['unit'];
                $unitValues = $unitDef['enum'] ?? ['inches'];
                $unitLabels = $unitDef['enumNames'] ?? $unitValues;

                $attribute[$key] = [
                    'unit' => $unitValues[0],
                    'value' => 10
                ];
                continue;
            }

            // Handle enums
            if (isset($def['enum'])) {
                $enumValues = $def['enum'];
                $enumLabels = $def['enumNames'] ?? $enumValues;

                $mappedOptions = [];
                foreach ($enumValues as $i => $val) {
                    $mappedOptions[] = [
                        'value' => $val,
                        'label' => $enumLabels[$i] ?? ucfirst($val)
                    ];
                }

                $attribute[$key] = [
                    'value' => $enumValues[0],
                    'options' => $mappedOptions
                ];
            } else {
                $type = $def['type'] ?? 'string';
                $value = match ($type) {
                    'string'  => $extractValidValue($def, $key),
                    'number'  => 1.0,
                    'integer' => 10,
                    'boolean' => false,
                    'array'   => $def['enum'] ?? $def['examples'] ?? ['default'],
                    default   => "{$attributeName}_{$key}"
                };

                $attribute[$key] = $value;
            }
        }

        // Add selectors
        foreach ($schemaDef['selectors'] ?? [] as $selector) {
            $attribute[$selector] = match ($selector) {
                'marketplace_id' => env('SPAPI_LWA_MARKETPLACE_ID'),
                'language_tag'   => 'en_US',
                default          => "{$attributeName}_{$selector}"
            };
        }

        return $attribute;
    };

    $payload = [];

    foreach ($properties as $attribute => $def) {
        $entry = $buildAttribute($attribute, $def);

        // Fix structure for item_package_dimensions
        if ($attribute === 'item_package_dimensions') {
            $payload[$attribute] = [$entry]; // Keep array wrapper for consistency
        } elseif ($attribute === 'bullet_point') {
            $payload[$attribute] = array_fill(0, 5, $entry);
        } else {
            $payload[$attribute] = [$entry];
        }
    }

    return $payload;
}


private function extractFormFields(array $schemaJson, array $payload): array
{
    $formFields = [];
    $properties = $schemaJson['properties'] ?? [];
    $languageTag = $schemaJson['$defs']['language_tag']['default'] ?? 'en_US';
    $marketplaceId = $schemaJson['$defs']['marketplace_id']['default'] ?? env('SPAPI_LWA_MARKETPLACE_ID');

    foreach ($payload as $attribute => $entries) {
        $schemaDef = $properties[$attribute]['items']['properties'] ?? [];

        foreach ($entries as $index => $entry) {
            $traverse = function ($value, $path = []) use (&$traverse, &$formFields, $attribute, $index, $schemaDef, $marketplaceId, $languageTag) {
                if (is_array($value) && Arr::isAssoc($value)) {
                    foreach ($value as $key => $subValue) {
                        $traverse($subValue, array_merge($path, [$key]));
                    }
                } else {
                    $flatKey = implode('][', $path);
                    $fieldName = "{$attribute}[{$index}][{$flatKey}]";

                    // Resolve schema definition
                    $def = $schemaDef[$path[0]]['properties'][$path[1] ?? ''] ?? $schemaDef[$path[0]] ?? [];

                    $options = [];
                    if (isset($def['enum'])) {
                        $enumValues = $def['enum'];
                        $enumLabels = $def['enumNames'] ?? [];

                        foreach ($enumValues as $i => $enumValue) {
                            $label = $enumLabels[$i] ?? $enumValue;
                            $options[] = [
                                'value' => $enumValue,
                                'label' => $label,
                                'marketplace_id' => $marketplaceId,
                                'language_tag' => $languageTag
                            ];
                        }
                    }

                    $formFields[] = [
                        'name'        => $fieldName,
                        'label'       => $def['title'] ?? ucfirst(str_replace('_', ' ', end($path))),
                        'placeholder' => $def['description'] ?? '',
                        'value'       => $value,
                        'type'        => isset($def['enum']) ? 'select' : 'text',
                        'options'     => $options,
                        'minLength'   => $def['minLength'] ?? null,
                        'maxLength'   => $def['maxLength'] ?? null,
                        'marketplace_id' => $marketplaceId,
                        'language_tag'   => $languageTag
                    ];
                }
            };

            $traverse($entry);
        }
    }

    return $formFields;
}

public function flattenPayload($data)
{
    if (is_array($data)) {
        foreach ($data as $key => $val) {
            // If it's a dropdown structure with only 'value'
            if (is_array($val) && isset($val['value']) && count($val) === 1) {
                $data[$key] = $val['value'];
            }
            // If it's a nested structure (e.g. unit dropdown or dimensions)
            elseif (is_array($val)) {
                $data[$key] = $this->flattenPayload($val);
            }
        }
    }
    return $data;
}

function unwrapValue($input) {
    // Recursively unwrap 'value' => ['value' => ...]
    while (is_array($input) && array_key_exists('value', $input) && count($input) === 1) {
        $input = $input['value'];
    }
    return $input;
}



public function amazonsubmitDraft(Request $request){
    $amazon = new AmazonProductService();   
$sku=$request->sku[0]['value'];
$productType=$request->product_type;
    // $flatInput = $request->all()->except('sku','product_type'); // Laravel auto-parses nested names
    $flatInput = Arr::except($request->all(), ['sku', 'product_type','_token','button']);
    $payload = $flatInput;
    
foreach ($flatInput as $attribute => $entries) {
    if (is_array($entries)) {
        foreach ($entries as $index => $entry) {
            foreach ($entry as $key => $value) {
                if (is_array($value)) {
                    foreach ($value as $subKey => $subVal) {
                        $payload[$attribute][$index][$key][$subKey] = $this->unwrapValue($subVal);
                    }
                } else {
                    $payload[$attribute][$index][$key] = $this->unwrapValue($value);
                }
            }
        }
    }
}

       
dd($payload);
    $response = $amazon->itempushAsDraft($sku,$productType ,$payload);
    $hasErrors = isset($response['errors']) && !empty($response['errors']);


    // CREATE A ENTRY FOR AMAZON LISTING STATUS  
    $listingStatus = new MarketplaceListingStatus();
    $listingStatus->create([
    'marketplace'   => 'Amazon',
    'sku'           => $sku,
    'status'        => $hasErrors
        ? json_encode($response['errors'], JSON_UNESCAPED_UNICODE)
        : ($response['status'] ?? 'SUCCESS'),
    'submissionId'  => $hasErrors
        ? ''
        : ($response['submissionId'] ?? ''),
    'issues'        => $hasErrors
        ? ''
        : json_encode($response['issues'] ?? [], JSON_UNESCAPED_UNICODE),
]);


    // CREATE A ENTRY FOR AMAZON LISTING STATUS
    return response()->json($response);
}

function buildAttributeFromSchema(string $attributeName, array $schemaDef): array {
    $itemsDef = $schemaDef['items']['properties'] ?? [];
    $requiredKeys = $schemaDef['items']['required'] ?? [];
    $selectors = $schemaDef['selectors'] ?? [];
    $attribute = [];

    foreach ($requiredKeys as $key) {
        $def = $itemsDef[$key] ?? [];

        // Skip $ref
        if (isset($def['$ref'])) continue;

        // Prefer "not_applicable" if in enum
        if (isset($def['enum'])) {
            foreach ($def['enum'] as $enumValue) {
                if (strtolower($enumValue) === 'not_applicable') {
                    $attribute[$key] = 'not_applicable';
                    continue 2;
                }
            }
            $attribute[$key] = $def['enum'][0];
            continue;
        }

        // Check anyOf for enum
        if (isset($def['anyOf'])) {
            foreach ($def['anyOf'] as $option) {
                if (isset($option['enum'])) {
                    foreach ($option['enum'] as $enumValue) {
                        if (strtolower($enumValue) === 'not_applicable') {
                            $attribute[$key] = 'not_applicable';
                            continue 3;
                        }
                    }
                    $attribute[$key] = $option['enum'][0];
                    continue 2;
                }
            }
        }

        // Use example if valid
        if (isset($def['examples'][0]) && $def['examples'][0] !== '(Going to be a string)') {
            $attribute[$key] = $def['examples'][0];
            continue;
        }

        // Fallback by type
        $type = $def['type'] ?? 'string';
        $attribute[$key] = match ($type) {
            'string' => "{$attributeName}_{$key}",
            'number' => 1.0,
            'boolean' => false,
            default => "{$attributeName}_{$key}"
        };
    }

    // Add selectors
    if (in_array('marketplace_id', $selectors)) {
        $attribute['marketplace_id'] = env('SPAPI_LWA_MARKETPLACE_ID');
    }
    if (in_array('language_tag', $selectors)) {
        $attribute['language_tag'] = 'en_US';
    }

    return $attribute;
}


function extractValidValue(array $valueSchema, string $attributeName): mixed {
    // Prefer "not_applicable" if present
    if (isset($valueSchema['enum']) && is_array($valueSchema['enum'])) {
        foreach ($valueSchema['enum'] as $enumValue) {
            if (strtolower($enumValue) === 'not_applicable') {
                return 'not_applicable';
            }
        }
        return $valueSchema['enum'][0]; // fallback to first enum
    }

    // Check anyOf for enum
    if (isset($valueSchema['anyOf'])) {
        foreach ($valueSchema['anyOf'] as $option) {
            if (isset($option['enum']) && is_array($option['enum'])) {
                foreach ($option['enum'] as $enumValue) {
                    if (strtolower($enumValue) === 'not_applicable') {
                        return 'not_applicable';
                    }
                }
                return $option['enum'][0];
            }
        }
    }

    // Use example only if it's not a placeholder
    if (isset($valueSchema['examples'][0]) && $valueSchema['examples'][0] !== '(Going to be a string)') {
        return $valueSchema['examples'][0];
    }

    // Fallback
    return "{$attributeName}_value";
}

function extractEnumOrExample(array $valueSchema, string $attributeName) {
    // Direct enum
    if (isset($valueSchema['enum'][0])) {
        return $valueSchema['enum'][0];
    }

    // Enum inside anyOf
    if (isset($valueSchema['anyOf'])) {
        foreach ($valueSchema['anyOf'] as $option) {
            if (isset($option['enum'][0])) {
                return $option['enum'][0];
            }
        }
    }

    // Fallback to example
    if (isset($valueSchema['examples'][0])) {
        return $valueSchema['examples'][0];
    }

    return "{$attributeName}_value";
}


public function validatePayload(array $payload, string $schemaPath): array
{
    $validator = new Validator();

    // Load schema from file
    $schemaJson = file_get_contents($schemaPath);
    $schemaData = json_decode($schemaJson);

    // Validate payload
    $result = $validator->validate(json_decode(json_encode($payload)), $schemaData);

    if ($result->isValid()) {
        return ['valid' => true, 'errors' => []];
    }

    $errors = [];
    foreach ($result->error()->subErrors() as $error) {
        $errors[] = [
            'message' => $error->message(),
            'path' => $error->dataPointer(),
            'keyword' => $error->keyword(),
        ];
    }

    return ['valid' => false, 'errors' => $errors];
}




}

