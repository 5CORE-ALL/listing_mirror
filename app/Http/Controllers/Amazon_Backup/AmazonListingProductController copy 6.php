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
    $schemaJson1 = $schemaJson;

    // 🧪 Build full payload with all fields
    $allpayload = $this->buildFullPayload($schemaJson1);

    // 🧪 Build filtered payload with only required fields
    $payload = $this->buildRequiredPayload($schemaJson1);

    $service = new SchemaValidationService();
    if (is_string($schemaJson)) {
        $schemaJson = json_decode($schemaJson);
    }
    if (is_array($schemaJson)) {
        $schemaJson = json_decode(json_encode($schemaJson));
    }
    if (!is_object($schemaJson) || !isset($schemaJson->type)) {
        return response()->json(['status' => 'error', 'message' => 'Invalid schema structure']);
    }

    $result = $service->validateJsonPayload($payload, $schemaJson);

     $issues = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $payload);
     $attributeList = collect($issues['issues'])->pluck('attributeNames')->flatten()->unique()->values();
     
    foreach ($attributeList as $attribute) {
    if (isset($allpayload[$attribute])) {
        $payload[$attribute] = $allpayload[$attribute];
    }
}
dd($payload);
$response = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $payload);
     dd($response);
    $formFields = $this->extractFormFields($schemaJson1, $payload);

    return response()->json([
        'status'     => $result['valid'] ? 'success' : 'error',
        'formdata'   => $formFields,
        'payload'    => $payload,
        'allpayload' => $allpayload,
        'schema'     => $schemaJson,
        'errors'     => $result['errors'],
    ]);
}

private function buildFullPayload(array $schemaJson): array
{
    $payload = [];
    $properties = $schemaJson['properties'] ?? [];

    foreach ($properties as $attribute => $def) {
        $items = $def['items']['properties'] ?? [];
        $entry = [];

        foreach ($items as $key => $fieldDef) {
            $initialValue = null;
            if (isset($fieldDef['default'])) {
                $initialValue = $fieldDef['default'];
            } elseif (isset($fieldDef['examples']) && is_array($fieldDef['examples'])) {
                $initialValue = $fieldDef['examples'][0];
            } elseif (!isset($fieldDef['enum'])) {
                $initialValue = '';
            }

            $field = [
                'value'       => $initialValue,
                'title'       => $fieldDef['title'] ?? ucfirst(str_replace('_', ' ', $key)),
                'description' => $fieldDef['description'] ?? '',
                'minLength'   => $fieldDef['minLength'] ?? null,
                'maxLength'   => $fieldDef['maxLength'] ?? null,
                'type'        => isset($fieldDef['enum']) ? 'select' : 'text',
                'options'     => [],
            ];

            if (isset($fieldDef['enum'])) {
                $enumValues = $fieldDef['enum'];
                $enumLabels = $fieldDef['enumNames'] ?? [];
                foreach ($enumValues as $i => $enumValue) {
                    $option = [
                        'value' => $enumValue,
                        'label' => $enumLabels[$i] ?? $enumValue,
                    ];
                    if (isset($fieldDef['marketplace_id'])) {
                        $option['marketplace_id'] = $fieldDef['marketplace_id'];
                    }
                    if (isset($fieldDef['language_tag'])) {
                        $option['language_tag'] = $fieldDef['language_tag'];
                    }
                    if (isset($fieldDef['options']) && is_array($fieldDef['options'])) {
                        $option['options'] = $fieldDef['options'];
                    }
                    $field['options'][] = $option;
                }
            }

            if (isset($fieldDef['marketplace_id'])) {
                $field['marketplace_id'] = $fieldDef['marketplace_id'];
            }
            if (isset($fieldDef['language_tag'])) {
                $field['language_tag'] = $fieldDef['language_tag'];
            }

            $entry[$key] = $field;
        }

        $payload[$attribute] = [$entry];
    }

    return $payload;
}

private function buildRequiredPayload(array $schemaJson): array
{
    $payload = [];
    $required =$schemaJson['required'];
    $properties = $schemaJson['properties'] ?? [];
    
    foreach ($properties as $attribute => $def) {
        if(in_array($attribute,$required)){
$items = $def['items']['properties'] ?? [];
        $requiredFields = $def['items']['required'] ?? [];
        $entry = [];

        foreach ($requiredFields as $key) {
            $fieldDef = $items[$key] ?? [];

            $initialValue = null;
            if (isset($fieldDef['default'])) {
                $initialValue = $fieldDef['default'];
            } elseif (isset($fieldDef['examples']) && is_array($fieldDef['examples'])) {
                $initialValue = $fieldDef['examples'][0];
            } elseif (!isset($fieldDef['enum'])) {
                $initialValue = '';
            }

            $field = [
                'value'       => $initialValue,
                'title'       => $fieldDef['title'] ?? ucfirst(str_replace('_', ' ', $key)),
                'description' => $fieldDef['description'] ?? '',
                'minLength'   => $fieldDef['minLength'] ?? null,
                'maxLength'   => $fieldDef['maxLength'] ?? null,
                'type'        => isset($fieldDef['enum']) ? 'select' : 'text',
                'options'     => [],
            ];

            if (isset($fieldDef['enum'])) {
                $enumValues = $fieldDef['enum'];
                $enumLabels = $fieldDef['enumNames'] ?? [];
                foreach ($enumValues as $i => $enumValue) {
                    $option = [
                        'value' => $enumValue,
                        'label' => $enumLabels[$i] ?? $enumValue,
                    ];
                    if (isset($fieldDef['marketplace_id'])) {
                        $option['marketplace_id'] = $fieldDef['marketplace_id'];
                    }
                    if (isset($fieldDef['language_tag'])) {
                        $option['language_tag'] = $fieldDef['language_tag'];
                    }
                    if (isset($fieldDef['options']) && is_array($fieldDef['options'])) {
                        $option['options'] = $fieldDef['options'];
                    }
                    $field['options'][] = $option;
                }
            }

            if (isset($fieldDef['marketplace_id'])) {
                $field['marketplace_id'] = $fieldDef['marketplace_id'];
            }
            if (isset($fieldDef['language_tag'])) {
                $field['language_tag'] = $fieldDef['language_tag'];
            }

            $entry[$key] = $field;
        }

        if ($attribute === 'bullet_point') {
            $bulletEntries = [];
            for ($i = 0; $i < 5; $i++) {
                $bulletEntries[] = $entry;
            }
            $payload[$attribute] = $bulletEntries;
        } elseif (!empty($entry)) {
            $payload[$attribute] = [$entry];
        }
        }        
    }

    return $payload;
}

private function buildBlankPayload(array $schemaJson): array
{
    $payload = [];
    $properties = $schemaJson['properties'] ?? [];

    foreach ($properties as $attribute => $def) {
        $items = $def['items']['properties'] ?? [];
        $requiredFields = $def['items']['required'] ?? [];
        $entry = [];

        foreach ($requiredFields as $key) {
            $fieldDef = $items[$key] ?? [];

            $initialValue = null;
            if (isset($fieldDef['default'])) {
                $initialValue = $fieldDef['default'];
            } elseif (isset($fieldDef['examples']) && is_array($fieldDef['examples'])) {
                $initialValue = $fieldDef['examples'][0];
            } elseif (!isset($fieldDef['enum'])) {
                $initialValue = '';
            }

            $field = [
                'value'       => $initialValue,
                'title'       => $fieldDef['title'] ?? ucfirst(str_replace('_', ' ', $key)),
                'description' => $fieldDef['description'] ?? '',
                'minLength'   => $fieldDef['minLength'] ?? null,
                'maxLength'   => $fieldDef['maxLength'] ?? null,
                'type'        => isset($fieldDef['enum']) ? 'select' : 'text',
                'options'     => [],
            ];

            if (isset($fieldDef['enum'])) {
                $enumValues = $fieldDef['enum'];
                $enumLabels = $fieldDef['enumNames'] ?? [];

                foreach ($enumValues as $i => $enumValue) {
                    $option = [
                        'value' => $enumValue,
                        'label' => $enumLabels[$i] ?? $enumValue,
                    ];
                    if (isset($fieldDef['marketplace_id'])) {
                        $option['marketplace_id'] = $fieldDef['marketplace_id'];
                    }
                    if (isset($fieldDef['language_tag'])) {
                        $option['language_tag'] = $fieldDef['language_tag'];
                    }
                    if (isset($fieldDef['options']) && is_array($fieldDef['options'])) {
                        $option['options'] = $fieldDef['options'];
                    }
                    $field['options'][] = $option;
                }
            }

            if (isset($fieldDef['marketplace_id'])) {
                $field['marketplace_id'] = $fieldDef['marketplace_id'];
            }
            if (isset($fieldDef['language_tag'])) {
                $field['language_tag'] = $fieldDef['language_tag'];
            }

            $entry[$key] = $field;
        }

        // ✅ Special handling for bullet_point
        if ($attribute === 'bullet_point') {
            $bulletEntries = [];
            for ($i = 0; $i < 5; $i++) {
                $bulletEntries[] = $entry;
            }
            $payload[$attribute] = $bulletEntries;
        } elseif (!empty($entry)) {
            $payload[$attribute] = [$entry];
        }
    }

    return $payload;
}

private function extractFormFields(array $schemaJson, array $payload): array
{
    $formFields = [];
    $properties = $schemaJson['properties'] ?? [];

    foreach ($payload as $attribute => $entries) {
        $schemaDef = $properties[$attribute]['items']['properties'] ?? [];

        foreach ($entries as $index => $entry) {
            foreach ($entry as $key => $value) {
                $def = $schemaDef[$key] ?? [];

                $options = [];
                if (isset($def['enum'])) {
                    $enumValues = $def['enum'];
                    $enumLabels = $def['enumNames'] ?? [];

                    foreach ($enumValues as $i => $enumValue) {
                        $label = $enumLabels[$i] ?? $enumValue;
                        $option = [
                            'value' => $enumValue,
                            'label' => $label,
                        ];

                        if (isset($def['marketplace_id'])) {
                            $option['marketplace_id'] = $def['marketplace_id'];
                        }
                        if (isset($def['language_tag'])) {
                            $option['language_tag'] = $def['language_tag'];
                        }
                        if (isset($def['options']) && is_array($def['options'])) {
                            $option['options'] = $def['options'];
                        }

                        $options[] = $option;
                    }
                }

                // ✅ Always include language_tag as hidden field
                $languageTag = $def['language_tag'] ?? $value['language_tag'] ?? 'en_us';

                $formFields[] = [
                    'name'        => "{$attribute}[{$index}][{$key}]",
                    'label'       => $def['title'] ?? ucfirst(str_replace('_', ' ', "{$attribute} {$key}")),
                    'placeholder' => $def['description'] ?? '',
                    'value'       => $value['value'] ?? '',
                    'type'        => isset($def['enum']) ? 'select' : 'text',
                    'options'     => $options,
                    'minLength'   => $def['minLength'] ?? null,
                    'maxLength'   => $def['maxLength'] ?? null,
                    'marketplace_id' => $value['marketplace_id'] ?? $def['marketplace_id'] ?? null,
                    'language_tag'   => $languageTag, // ✅ always present, always hidden in frontend
                    'standardized_values' => $value['standardized_values'] ?? null,
                ];
            }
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
    $payload = [];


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

    // CREATE A ENTRY FOR AMAZON LISTING STATUS  
    $listingStatus = new MarketplaceListingStatus();
    $listingStatus->create([
        'marketplace'    => 'Amazon',
        'sku'            => $sku,
        'status'         => $response['status'],    
        'submissionId'   => $response['submissionId'],
        'issues'         => json_encode($response['issues']), 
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

