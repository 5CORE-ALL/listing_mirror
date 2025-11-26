<?php

namespace App\Helpers;

use App\Models\Product;
use App\Helpers\SmartFieldMatcher;
use Illuminate\Support\Facades\Log;

class AmazonSchemaHelper
{
    protected $requiredFields = [
        'item_name',
        'brand',
        'product_description',
        'condition_type',
        'fulfillment_availability',
        'supplier_declared_dg_hz_regulation'
    ];

    protected $conditionalRequiredFields = [
        'list_price' => ['new', 'refurbished'], // Required for certain conditions
        'model_number' => ['brand' => ['!=', 'GENERIC']], // Required for branded items
    ];

    /**
     * Map product to Amazon schema with validation focus
     */
    public function mapToAmazonSchema(Product $product, array $schema): array
    {
        try {
            $schemaProperties = $this->extractSchemaProperties($schema);
            $matcher = new SmartFieldMatcher($product, $schemaProperties);

            // Get only required fields first for draft validation
            $attributes = $this->mapRequiredFields($matcher, $product);

            // Add product-specific required fields based on product type
            $attributes = $this->addProductSpecificFields($attributes, $matcher, $product);

            // Validate the mapping
            $this->validateMapping($attributes, $product);

            Log::channel('amazon')->info('Schema mapping completed', [
                'product_id' => $product->id,
                'mapped_fields' => count($attributes),
                'required_fields' => count($this->requiredFields)
            ]);

            return $attributes;

        } catch (\Exception $e) {
            Log::channel('amazon')->error('Schema mapping failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage()
            ]);

            // Return minimal viable mapping
            return $this->getMinimalMapping($product);
        }
    }

    /**
     * Extract schema properties and requirements
     */
    protected function extractSchemaProperties(array $schema): array
    {        
        $properties = [];

        if (isset($schema['properties'])) {
            foreach ($schema['properties'] as $field => $config) {
                $properties[$field] = [
                    'type' => $config['type'] ?? 'string',
                    'required' => in_array($field, $schema['required'] ?? []),
                    'description' => $config['description'] ?? '',
                    'format' => $config['format'] ?? null,
                    'items' => $config['items'] ?? null,
                ];
            }
        }

        return $properties;
    }

    /**
     * Map only required fields for draft validation
     */
    protected function mapRequiredFields(SmartFieldMatcher $matcher, Product $product): array
    {
        $attributes = [];

        foreach ($this->requiredFields as $field) {
            $value = $this->mapField($field, $matcher, $product);
            if ($value !== null) {
                $attributes[$field] = $value;
            }
        }

        return $attributes;
    }

    /**
     * Map individual field with fallbacks
     */
    protected function mapField(string $field, SmartFieldMatcher $matcher, Product $product): ?array
    {
        // Try smart matching first
        $value = $matcher->findBestMatch($field);

        // Apply fallbacks for critical fields
        if ($value === null) {
            $value = $this->getFallbackValue($field, $product);
        }

        if ($value === null) {
            return null;
        }

        return $this->formatFieldForAmazon($field, $value);
    }

    /**
     * Get fallback values for required fields
     */
    protected function getFallbackValue(string $field, Product $product): mixed
    {
        return match($field) {
            'item_name' => $product->name ?? $product->title ?? 'Product Name',
            'brand' => $product->brand?->name ?? 'GENERIC',
            'product_description' => $product->description ?? 'Product description will be updated.',
            'condition_type' => 'new_new',
            'list_price' => $product->price ?? 9.99,
            'model_number' => $product->sku ?? 'MODEL-' . $product->id,
            'manufacturer' => $product->brand?->name ?? 'Generic',
            'country_of_origin' => 'US',
            'size'=>'medium',
            'compatible_devices'=>'any',
            'number_of_pieces'=>$product->min_qty,
            default => null
        };
    }

    /**
     * Format field value for Amazon API
     */
    protected function formatFieldForAmazon(string $field, mixed $value): array
    {
        switch ($field) {
            case 'item_name':
            case 'product_description':
            case 'model_name':
            case 'directions':
                return [
                    [
                        'value' => $this->sanitizeText($value),
                        'language_tag' => 'en_US'
                    ]
                ];

            case 'brand':
            case 'manufacturer':
                return [
                    [
                        'value' => strtoupper($this->sanitizeText($value)),
                        'language_tag' => 'en_US'
                    ]
                ];

            case 'model_number':
            case 'item_type_keyword':
                return [
                    [
                        'value' => $this->sanitizeText($value)
                    ]
                ];

            case 'list_price':
                return [
                    [
                        'value' => floatval($value),
                        'currency' => 'USD'
                    ]
                ];

            case 'condition_type':
                return [
                    [
                        'value' => $this->normalizeCondition($value)
                    ]
                ];

            case 'fulfillment_availability':
                return [
                    [
                        'fulfillment_channel_code' => 'DEFAULT',
                        'is_inventory_available' => true
                    ]
                ];

            case 'supplier_declared_dg_hz_regulation':
                return [
                    [
                        'value' => 'not_applicable'
                    ]
                ];

            case 'supplier_declared_has_product_identifier_exemption':
                return [
                    [
                        'value' => true
                    ]
                ];

            case 'unit_count':
                return [
                    [
                        'value' => intval($value ?: 1),
                        'type' => [
                            'value' => 'Count',
                            'language_tag' => 'en_US'
                        ]
                    ]
                ];

            case 'country_of_origin':
                return [
                    [
                        'value' => $this->normalizeCountryCode($value)
                    ]
                ];

            case 'color':
            case 'material':
            case 'care_instructions':
                return [
                    [
                        'value' => $this->sanitizeText($value),
                        'language_tag' => 'en_US'
                    ]
                ];

            case 'bullet_point':
                if (is_array($value)) {
                    return array_map(fn($item) => [
                        'value' => $this->sanitizeText($item),
                        'language_tag' => 'en_US'
                    ], array_slice($value, 0, 5)); // Amazon allows max 5 bullet points
                }
                return [
                    [
                        'value' => $this->sanitizeText($value),
                        'language_tag' => 'en_US'
                    ]
                ];

            case 'merchant_shipping_group':
                return [
                    [
                        'value' => 'legacy-template-id'
                    ]
                ];

            default:
                // Generic formatting
                if (is_numeric($value)) {
                    return [
                        [
                            'value' => $value
                        ]
                    ];
                }

                return [
                    [
                        'value' => $this->sanitizeText($value),
                        'language_tag' => 'en_US'
                    ]
                ];
        }
    }

    /**
     * Add product-specific required fields
     */
    protected function addProductSpecificFields(array $attributes, SmartFieldMatcher $matcher, Product $product): array
    {
        // Add list_price if condition is new or refurbished
        $condition = $attributes['condition_type'][0]['value'] ?? 'new_new';
        if (in_array($condition, ['New', 'refurbished']) && !isset($attributes['list_price'])) {
            $price = $this->mapField('list_price', $matcher, $product);
            if ($price) {
                $attributes['list_price'] = $price;
            }
        }

        // Add model_number if brand is not GENERIC
        $brand = $attributes['brand'][0]['value'] ?? 'GENERIC';
        if ($brand !== 'GENERIC' && !isset($attributes['model_number'])) {
            $model = $this->mapField('model_number', $matcher, $product);
            if ($model) {
                $attributes['model_number'] = $model;
            }
        }

        return $attributes;
    }

    /**
     * Validate the mapping meets minimum requirements
     */
    protected function validateMapping(array $attributes, Product $product): void
    {
        $missing = [];

        foreach ($this->requiredFields as $field) {
            if (!isset($attributes[$field]) || empty($attributes[$field])) {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            throw new \Exception('Missing required fields: ' . implode(', ', $missing));
        }

        // Validate field formats
        $this->validateFieldFormats($attributes);
    }

    /**
     * Validate field formats
     */
    protected function validateFieldFormats(array $attributes): void
    {
        // Validate price format
        if (isset($attributes['list_price'])) {
            $price = $attributes['list_price'][0]['value'] ?? null;
            if (!is_numeric($price) || $price <= 0) {
                throw new \Exception('Invalid list_price format');
            }
        }

        // Validate text length limits
        if (isset($attributes['item_name'])) {
            $name = $attributes['item_name'][0]['value'] ?? '';
            if (strlen($name) > 200) {
                throw new \Exception('item_name exceeds 200 character limit');
            }
        }

        if (isset($attributes['product_description'])) {
            $description = $attributes['product_description'][0]['value'] ?? '';
            if (strlen($description) > 2000) {
                throw new \Exception('product_description exceeds 2000 character limit');
            }
        }
    }

    /**
     * Get minimal mapping for fallback
     */
    protected function getMinimalMapping(Product $product): array
    {
        return [
            'item_name' => [
                [
                    'value' => $product->name ?? 'Product Name',
                    'language_tag' => 'en_US'
                ]
            ],
            'brand' => [
                [
                    'value' => $product->brand?->name ?? 'GENERIC',
                    'language_tag' => 'en_US'
                ]
            ],
            'manufacturer' => [
                [
                    'value' => $product->brand?->name ?? 'GENERIC',
                    'language_tag' => 'en_US'
                ]
            ],
            'product_description' => [
                [
                    'value' => $product->description ?? 'Product description will be updated.',
                    'language_tag' => 'en_US'
                ]
            ],
            'condition_type' => [
                [
                    'value' => 'new_new'
                ]
            ],
            'compatible_devices' => [
                [
                    'value' => 'Any'
                ]
            ],

            'supplier_declared_dg_hz_regulation' => [
                [
                    'value' => 'not_applicable'
                ]
            ],

            'fulfillment_availability' => [
                [
                    'fulfillment_channel_code' => 'DEFAULT',
                    "is_inventory_available"=> true
                ]
            ],                         
           
            'list_price' => [
                [
                    'value' => floatval($product->price ?? 9.99),
                    'currency' => 'USD'
                ]
            ],
            'model_number' => [
                [
                    'value' => $product->sku ?? 'MODEL-' . $product->id
                ]
            ],
            'part_number' => [
                [
                    'value' => $product->sku ?? 'PART-' . $product->id
                ]
            ],
            'country_of_origin' => [
                [
                    'value' => 'US'
                ]
            ],
            'warranty_description' => [
                [
                    'value' => 'No warranty information available'
                ]
            ],
            'item_type_keyword' => [
                [
                    'value' => 'musical-instrument-accessory'
                ]
            ],
            'size' => [
                [
                    'value' => 'medium'
                ]
            ],
            'number_of_pieces' => [
                [
                    'value' => 1
                ]
            ],
            'bullet_point' => [
                [
                    'value' => 'Quality product with reliable performance',
                    'language_tag' => 'en_US'
                ]
            ],
            'fulfillment_availability' => [
                [
                    'fulfillment_channel_code' => 'DEFAULT',
                    'is_inventory_available' => true
                ]
            ],
            'supplier_declared_dg_hz_regulation' => [
                [
                    'value' => 'not_applicable'
                ]
            ],
            'supplier_declared_has_product_identifier_exemption' => [
                [
                    'value' => true
                ]
            ]
        ];
    }

    /**
     * Sanitize text for Amazon requirements
     */
    protected function sanitizeText(mixed $value): string
    {
        if (!is_string($value)) {
            $value = (string) $value;
        }

        // Remove HTML tags
        $value = strip_tags($value);

        // Remove excessive whitespace
        $value = preg_replace('/\s+/', ' ', $value);

        // Trim
        $value = trim($value);

        return $value;
    }

    /**
     * Normalize condition values
     */
    protected function normalizeCondition(mixed $condition): string
    {
        $conditionMap = [
            'new' => 'new_new',
            'used' => 'used_good',
            'refurbished' => 'refurbished',
            'damaged' => 'used_acceptable',
            'open_box' => 'used_like_new',
        ];

        $normalized = strtolower(trim($condition));
        return $conditionMap[$normalized] ?? 'new';
    }

    /**
     * Normalize country codes
     */
    protected function normalizeCountryCode(mixed $country): string
    {
        $countryMap = [
            'united states' => 'US',
            'usa' => 'US',
            'america' => 'US',
            'china' => 'CN',
            'germany' => 'DE',
            'uk' => 'GB',
            'united kingdom' => 'GB',
            'canada' => 'CA',
            'mexico' => 'MX',
        ];

        $normalized = strtolower(trim($country));
        return $countryMap[$normalized] ?? 'US';
    }
}
