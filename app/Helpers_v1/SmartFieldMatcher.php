<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Str;

class SmartFieldMatcher
{
    protected $product;
    protected $schemaProperties;
    protected $productData;
    protected $semanticMappings;
    protected $requiredFields;

    public function __construct(Product $product, array $schemaProperties)
    {
        $this->product = $product;
        $this->schemaProperties = $schemaProperties;
        $this->productData = $this->flattenProductData($product);
        $this->requiredFields = $this->extractRequiredFields($schemaProperties);
        $this->initializeSemanticMappings();
    }

    /**
     * Extract required fields from schema
     */
    protected function extractRequiredFields(array $schemaProperties): array
    {
        $required = [];
        foreach ($schemaProperties as $field => $config) {
            if (($config['required'] ?? false) ||
                in_array($field, ['item_name', 'brand', 'product_description', 'list_price', 'condition_type'])) {
                $required[] = $field;
            }
        }
        return $required;
    }

    /**
     * Get only required field mappings for draft validation
     */
    public function getRequiredFieldMappings(): array
    {
        $mappings = [];

        foreach ($this->requiredFields as $field) {
            $value = $this->findBestMatch($field);
            if ($value !== null) {
                $mappings[$field] = $this->formatFieldValue($field, $value);
            }
        }

        return $mappings;
    }

    /**
     * Flatten product data including relationships
     */
    protected function flattenProductData(Product $product): array
    {
        $data = $product->toArray();

        // Include related data
        if ($product->brand) {
            $data = array_merge($data, [
                'brand_name' => $product->brand->name,
                'brand_id' => $product->brand->id,
                'manufacturer' => $product->brand->name,
            ]);
        }

        // Include calculated/derived fields
        $data['package_weight'] = $data['package_weight'] ?? ($data['weight'] ?? 0) * 1.2;
        $data['shipping_weight'] = $data['shipping_weight'] ?? $data['package_weight'] ?? 0;

        return $data;
    }

    /**
     * Initialize semantic mapping patterns (optimized for common Amazon fields)
     */
    protected function initializeSemanticMappings(): void
    {
        $this->semanticMappings = [
            // Core required fields
            'item_name' => ['name', 'title', 'product_name', 'item_name'],
            'brand' => ['brand', 'manufacturer', 'brand_name', 'make'],
            'product_description' => ['description', 'product_description', 'long_description', 'details'],
            'list_price' => ['price', 'list_price', 'retail_price', 'unit_price', 'cost'],
            'condition_type' => ['condition', 'condition_type', 'item_condition', 'state'],

            // Common Amazon fields
            'model_number' => ['model', 'model_number', 'model_name', 'sku', 'part_number'],
            'color' => ['color', 'colour', 'finish', 'shade'],
            'material' => ['material', 'construction', 'made_of', 'fabric'],
            'weight' => ['weight', 'item_weight', 'product_weight', 'package_weight'],
            'country_of_origin' => ['origin', 'country', 'made_in', 'country_of_origin'],

            // Category-specific optimizations
            'animal_harness' => [
                'closure' => ['closure', 'buckle', 'fastening', 'clasp'],
                'specific_uses' => ['use', 'purpose', 'application', 'function'],
                'care_instructions' => ['care', 'cleaning', 'maintenance', 'wash'],
            ],
        ];
    }

    /**
     * Find the best match using optimized strategy for required fields only
     */
    public function findBestMatch(string $amazonField): mixed
    {
        // Priority 1: Direct mapping for critical fields
        $criticalMappings = $this->getCriticalFieldMappings();
        if (isset($criticalMappings[$amazonField])) {
            return $this->productData[$criticalMappings[$amazonField]] ?? null;
        }

        // Priority 2: Semantic mapping
        if (isset($this->semanticMappings[$amazonField])) {
            foreach ($this->semanticMappings[$amazonField] as $synonym) {
                if (isset($this->productData[$synonym]) && !empty($this->productData[$synonym])) {
                    return $this->productData[$synonym];
                }
            }
        }

        // Priority 3: Pattern matching for common fields
        return $this->findPatternMatch($amazonField);
    }

    /**
     * Critical field mappings for guaranteed matches
     */
    protected function getCriticalFieldMappings(): array
    {
        return [
            'item_name' => 'name',
            'brand' => 'brand_name',
            'product_description' => 'description',
            'list_price' => 'price',
            'condition_type' => 'condition',
            'model_number' => 'sku',
            'part_number' => 'sku',
            'manufacturer' => 'brand_name',
            'country_of_origin' => 'origin',
            'warranty_description' => 'warranty',
            'item_type_keyword' => 'category',
            'instrument' => 'type',
            'string' => 'gauge',
        ];
    }

    /**
     * Pattern matching for fields
     */
    protected function findPatternMatch(string $amazonField): mixed
    {
        $keywords = $this->extractKeywords($amazonField);

        foreach ($this->productData as $key => $value) {
            if (empty($value)) continue;

            $keyKeywords = $this->extractKeywords($key);
            $intersection = array_intersect($keywords, $keyKeywords);

            if (!empty($intersection)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Format field value according to Amazon schema requirements
     */
    protected function formatFieldValue(string $field, mixed $value): array
    {
        $fieldConfig = $this->schemaProperties[$field] ?? [];

        // Handle different Amazon field formats
        switch ($field) {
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

            default:
                // Default string format with language tag
                if (is_string($value)) {
                    return [
                        [
                            'value' => $value,
                            'language_tag' => 'en_US'
                        ]
                    ];
                }

                return [
                    [
                        'value' => $value
                    ]
                ];
        }
    }

    /**
     * Normalize condition to Amazon acceptable values
     */
    protected function normalizeCondition(mixed $condition): string
    {
        $conditionMap = [
            'new' => 'new',
            'used' => 'used_good',
            'refurbished' => 'refurbished',
            'damaged' => 'used_acceptable',
        ];

        $normalized = strtolower(trim($condition));
        return $conditionMap[$normalized] ?? 'new';
    }

    /**
     * Normalize country to ISO code
     */
    protected function normalizeCountryCode(mixed $country): string
    {
        $countryMap = [
            'united states' => 'US',
            'usa' => 'US',
            'china' => 'CN',
            'germany' => 'DE',
            'uk' => 'GB',
            'united kingdom' => 'GB',
        ];

        $normalized = strtolower(trim($country));
        return $countryMap[$normalized] ?? 'US';
    }

    /**
     * Extract keywords from field name
     */
    protected function extractKeywords(string $field): array
    {
        return array_filter(
            preg_split('/[_\-\s]+/', strtolower($field)),
            fn($word) => strlen($word) > 2 && !in_array($word, ['the', 'and', 'for', 'with'])
        );
    }

    /**
     * Validate that all required fields have values
     */
    public function validateRequiredFields(): array
    {
        $missing = [];
        $mappings = $this->getRequiredFieldMappings();

        foreach ($this->requiredFields as $field) {
            if (!isset($mappings[$field]) || empty($mappings[$field])) {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    /**
     * Get field mapping confidence score
     */
    public function getFieldConfidence(string $field): float
    {
        $value = $this->findBestMatch($field);

        if ($value === null) return 0.0;

        // Check if it's a critical mapping
        $criticalMappings = $this->getCriticalFieldMappings();
        if (isset($criticalMappings[$field])) {
            return isset($this->productData[$criticalMappings[$field]]) ? 1.0 : 0.0;
        }

        // Check semantic mapping confidence
        if (isset($this->semanticMappings[$field])) {
            foreach ($this->semanticMappings[$field] as $synonym) {
                if (isset($this->productData[$synonym])) {
                    return 0.9;
                }
            }
        }

        return 0.5; // Pattern match confidence
    }
}
