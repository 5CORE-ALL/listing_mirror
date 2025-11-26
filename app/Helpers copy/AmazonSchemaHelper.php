<?php

namespace App\Helpers;

use App\Models\Product;
use App\Helpers\SmartFieldMatcher;
use Illuminate\Support\Facades\Log;

class AmazonSchemaHelper
{
    protected $schema;
    protected $schemaProperties;
    protected $requiredFields;
    protected $defaultValues;
    protected $fieldEnums;
    
    /**
     * Map product to Amazon schema with full dynamic mapping
     */
    public function mapToAmazonSchema(Product $product, array $schema): array
    {
        try {
            $this->schema = $schema;
            $this->extractSchemaInformation($schema);
            
            $matcher = new SmartFieldMatcher($product, $this->schemaProperties);
            
            // Start with schema defaults
            $attributes = $this->applySchemaDefaults();
            
            // Map required fields with intelligent fallbacks
            $attributes = $this->mapRequiredFieldsIntelligently($matcher, $product, $attributes);
            
            // Map optional fields that we can confidently match
            $attributes = $this->mapOptionalFieldsSelectively($matcher, $product, $attributes);
            
            // Apply business rules and validations
            $attributes = $this->applyBusinessRules($attributes, $product);
            
            // Final validation
            $this->validateMappedAttributes($attributes, $product);

            Log::channel('amazon')->info('Dynamic schema mapping completed', [
                'product_id' => $product->id,
                'mapped_fields' => count($attributes),
                'required_fields' => count($this->requiredFields),
                'coverage' => $this->calculateCoverage($attributes)
            ]);

            return $attributes;

        } catch (\Exception $e) {
            Log::channel('amazon')->error('Schema mapping failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage()
            ]);

            return $this->getEmergencyMinimalMapping($product);
        }
    }
    
    /**
     * Extract comprehensive schema information
     */
    protected function extractSchemaInformation(array $schema): void
    {
        $this->schemaProperties = [];
        $this->requiredFields = $schema['required'] ?? [];
        $this->defaultValues = [];
        $this->fieldEnums = [];

        if (isset($schema['properties'])) {
            foreach ($schema['properties'] as $field => $config) {
                $this->schemaProperties[$field] = [
                    'type' => $config['type'] ?? 'string',
                    'required' => in_array($field, $this->requiredFields),
                    'description' => $config['description'] ?? '',
                    'format' => $config['format'] ?? null,
                    'items' => $config['items'] ?? null,
                    'enum' => $config['enum'] ?? null,
                    'default' => $config['default'] ?? null,
                    'examples' => $config['examples'] ?? [],
                    'minLength' => $config['minLength'] ?? null,
                    'maxLength' => $config['maxLength'] ?? null,
                    'minimum' => $config['minimum'] ?? null,
                    'maximum' => $config['maximum'] ?? null,
                ];
                
                // Store defaults and enums for quick access
                if (isset($config['default'])) {
                    $this->defaultValues[$field] = $config['default'];
                }
                
                if (isset($config['enum'])) {
                    $this->fieldEnums[$field] = $config['enum'];
                }
            }
        }
    }
    
    /**
     * Apply schema defaults as base mapping
     */
    protected function applySchemaDefaults(): array
    {
        $attributes = [];
        
        foreach ($this->defaultValues as $field => $defaultValue) {
            $attributes[$field] = $this->formatFieldForAmazon($field, $defaultValue);
        }
        
        return $attributes;
    }
    
    /**
     * Intelligently map required fields with contextual fallbacks
     */
    protected function mapRequiredFieldsIntelligently(SmartFieldMatcher $matcher, Product $product, array $attributes): array
    {
        foreach ($this->requiredFields as $field) {
            if (isset($attributes[$field])) {
                continue; // Already set by defaults
            }
            
            // Try smart matching first
            $value = $matcher->findBestMatch($field);
            
            // Apply intelligent fallbacks based on field context
            if ($value === null) {
                $value = $this->getIntelligentFallback($field, $product);
            }
            
            // Use enum defaults if available
            if ($value === null && isset($this->fieldEnums[$field])) {
                $value = $this->selectBestEnumValue($field, $this->fieldEnums[$field], $product);
            }
            
            if ($value !== null) {
                $attributes[$field] = $this->formatFieldForAmazon($field, $value);
            }
        }
        
        return $attributes;
    }
    
    /**
     * Map optional fields only if we have high confidence
     */
    protected function mapOptionalFieldsSelectively(SmartFieldMatcher $matcher, Product $product, array $attributes): array
    {
        foreach ($this->schemaProperties as $field => $config) {
            if ($config['required'] || isset($attributes[$field])) {
                continue;
            }
            
            // Only map if confidence is high
            $confidence = $matcher->getFieldConfidence($field);
            if ($confidence >= 0.8) {
                $value = $matcher->findBestMatch($field);
                if ($value !== null) {
                    $attributes[$field] = $this->formatFieldForAmazon($field, $value);
                }
            }
        }
        
        return $attributes;
    }
    
    /**
     * Get intelligent fallback values based on field semantics and product context
     */
    protected function getIntelligentFallback(string $field, Product $product): mixed
    {
        // Category-aware fallbacks
        $category = strtolower($product->category?->name ?? '');
        $productType = strtolower($product->type ?? '');
        
        return match($field) {
            'item_name' => $product->name ?? $product->title ?? "Quality {$category} Product",
            
            'brand' => $product->brand?->name ?? $this->inferBrandFromText($product) ?? 'Generic',
            
            'product_description' => $this->generateSmartDescription($product),
            
            'condition_type' => $this->inferCondition($product),
            
            'list_price' => $product->price ?? $this->estimatePrice($product),
            
            'model_number' => $product->model ?? $product->sku ?? "MODEL-{$product->id}",
            
            'manufacturer' => $product->manufacturer ?? $product->brand?->name ?? 'Generic Manufacturer',
            
            'country_of_origin' => $this->inferCountryFromProduct($product),
            
            'material' => $this->inferMaterialFromCategory($category, $product),
            
            'color' => $this->inferColorFromProduct($product),
            
            'size' => $this->inferSizeFromProduct($product, $category),
            
            'item_type_keyword' => $this->generateItemTypeKeyword($category, $productType),
            
            'compatible_devices' => $this->inferCompatibility($category, $product),
            
            'target_audience' => $this->inferTargetAudience($category),
            
            'age_range_description' => $this->inferAgeRange($category),
            
            'care_instructions' => $this->generateCareInstructions($category),
            
            'unit_count' => $product->quantity ?? $product->min_qty ?? 1,
            
            'package_weight' => $product->weight ?? $this->estimateWeight($category),
            
            'warranty_description' => $this->generateWarrantyDescription($product),
            
            'bullet_point' => $this->generateBulletPoints($product),
            
            default => $this->getGenericFallback($field, $product)
        };
    }
    
    /**
     * Select best enum value based on product context
     */
    protected function selectBestEnumValue(string $field, array $enumValues, Product $product): mixed
    {
        $category = strtolower($product->category?->name ?? '');
        $productName = strtolower($product->name ?? '');
        $description = strtolower($product->description ?? '');
        $searchText = "$category $productName $description";
        
        // Score enum values based on relevance
        $scores = [];
        foreach ($enumValues as $value) {
            $scores[$value] = $this->scoreEnumRelevance($value, $searchText, $field);
        }
        
        // Return highest scoring value, or first as fallback
        arsort($scores);
        return array_key_first($scores) ?? $enumValues[0];
    }
    
    /**
     * Score enum value relevance to product
     */
    protected function scoreEnumRelevance(string $enumValue, string $searchText, string $field): int
    {
        $score = 0;
        $enumLower = strtolower($enumValue);
        $words = explode(' ', $enumLower);
        
        foreach ($words as $word) {
            if (str_contains($searchText, $word)) {
                $score += strlen($word); // Longer matches score higher
            }
        }
        
        // Field-specific bonuses
        switch ($field) {
            case 'condition_type':
                if (str_contains($enumValue, 'new')) $score += 10;
                break;
            case 'target_audience':
                if (str_contains($enumValue, 'adult')) $score += 5;
                break;
        }
        
        return $score;
    }
    
    /**
     * Apply business rules and cross-field validations
     */
    protected function applyBusinessRules(array $attributes, Product $product): array
    {
        // Conditional requirements
        if (isset($attributes['condition_type'])) {
            $condition = $attributes['condition_type'][0]['value'] ?? '';
            if (in_array($condition, ['new', 'new_new']) && !isset($attributes['list_price'])) {
                $attributes['list_price'] = $this->formatFieldForAmazon('list_price', $product->price ?? 9.99);
            }
        }
        
        // Brand-specific rules
        if (isset($attributes['brand'])) {
            $brand = strtoupper($attributes['brand'][0]['value'] ?? '');
            if ($brand !== 'GENERIC' && !isset($attributes['model_number'])) {
                $attributes['model_number'] = $this->formatFieldForAmazon('model_number', 
                    $product->model ?? $product->sku ?? "MODEL-{$product->id}");
            }
        }
        
        // Amazon compliance fields
        if (!isset($attributes['fulfillment_availability'])) {
            $attributes['fulfillment_availability'] = [
                [
                    'fulfillment_channel_code' => 'DEFAULT',
                    'is_inventory_available' => true
                ]
            ];
        }
        
        if (!isset($attributes['supplier_declared_dg_hz_regulation'])) {
            $attributes['supplier_declared_dg_hz_regulation'] = [
                [
                    'value' => 'not_applicable'
                ]
            ];
        }
        
        return $attributes;
    }
    
    /**
     * Generate smart product description
     */
    protected function generateSmartDescription(Product $product): string
    {
        if ($product->description) {
            return $this->sanitizeText($product->description);
        }
        
        $parts = array_filter([
            $product->brand?->name ? "Quality {$product->brand->name} product" : null,
            $product->category?->name ? "in {$product->category->name} category" : null,
            "designed for reliable performance and customer satisfaction",
            $product->features ? "Key features: {$product->features}" : null
        ]);
        
        return implode('. ', $parts) . '.';
    }
    
    /**
     * Infer brand from product text
     */
    protected function inferBrandFromText(Product $product): ?string
    {
        $text = strtolower(($product->name ?? '') . ' ' . ($product->description ?? ''));
        
        // Common brand patterns
        $brandPatterns = [
            '/\b(sony|apple|samsung|microsoft|dell|hp|canon|nike|adidas)\b/i',
            '/\bmade by ([a-z]+)\b/i',
            '/\bmanufactured by ([a-z]+)\b/i',
        ];
        
        foreach ($brandPatterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return ucfirst($matches[1]);
            }
        }
        
        return null;
    }
    
    /**
     * Generate item type keyword based on category
     */
    protected function generateItemTypeKeyword(string $category, string $productType): string
    {
        $mappings = [
            'electronics' => 'electronic-device',
            'clothing' => 'apparel',
            'books' => 'book',
            'tools' => 'tool',
            'home' => 'home-decor',
            'kitchen' => 'kitchen-appliance',
            'sports' => 'sports-equipment',
            'automotive' => 'automotive-part',
            'beauty' => 'beauty-product',
            'health' => 'health-product',
            'toys' => 'toy',
            'music' => 'musical-instrument',
            'pet' => 'pet-supply',
        ];
        
        foreach ($mappings as $key => $value) {
            if (str_contains($category, $key) || str_contains($productType, $key)) {
                return $value;
            }
        }
        
        return 'general-product';
    }
    
    /**
     * Calculate mapping coverage percentage
     */
    protected function calculateCoverage(array $attributes): array
    {
        $totalRequired = count($this->requiredFields);
        $mappedRequired = 0;
        
        foreach ($this->requiredFields as $field) {
            if (isset($attributes[$field])) {
                $mappedRequired++;
            }
        }
        
        $totalOptional = count($this->schemaProperties) - $totalRequired;
        $mappedOptional = count($attributes) - $mappedRequired;
        
        return [
            'required_coverage' => $totalRequired > 0 ? round(($mappedRequired / $totalRequired) * 100, 2) : 100,
            'optional_coverage' => $totalOptional > 0 ? round(($mappedOptional / $totalOptional) * 100, 2) : 0,
            'overall_coverage' => round((count($attributes) / count($this->schemaProperties)) * 100, 2)
        ];
    }
    
    /**
     * Enhanced field formatting with schema-aware validation
     */
    protected function formatFieldForAmazon(string $field, mixed $value): array
    {
        $fieldConfig = $this->schemaProperties[$field] ?? [];
        
        // Validate against schema constraints
        if (isset($fieldConfig['enum']) && !in_array($value, $fieldConfig['enum'])) {
            $value = $this->selectBestEnumValue($field, $fieldConfig['enum'], new \stdClass());
        }
        
        // Apply length constraints
        if (is_string($value)) {
            if (isset($fieldConfig['maxLength'])) {
                $value = substr($value, 0, $fieldConfig['maxLength']);
            }
            if (isset($fieldConfig['minLength']) && strlen($value) < $fieldConfig['minLength']) {
                $value = str_pad($value, $fieldConfig['minLength'], ' ');
            }
        }
        
        // Format based on field type and Amazon requirements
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

            case 'bullet_point':
                if (is_array($value)) {
                    return array_map(fn($item) => [
                        'value' => $this->sanitizeText($item),
                        'language_tag' => 'en_US'
                    ], array_slice($value, 0, 5));
                }
                return [
                    [
                        'value' => $this->sanitizeText($value),
                        'language_tag' => 'en_US'
                    ]
                ];

            default:
                // Use schema type to determine format
                $type = $fieldConfig['type'] ?? 'string';
                
                switch ($type) {
                    case 'number':
                    case 'integer':
                        return [
                            [
                                'value' => is_numeric($value) ? $value : 0
                            ]
                        ];
                        
                    case 'boolean':
                        return [
                            [
                                'value' => (bool) $value
                            ]
                        ];
                        
                    default:
                        return [
                            [
                                'value' => $this->sanitizeText($value),
                                'language_tag' => 'en_US'
                            ]
                        ];
                }
        }
    }
    
    /**
     * Emergency minimal mapping when all else fails
     */
    protected function getEmergencyMinimalMapping(Product $product): array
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
                    'value' => $product->brand?->name ?? 'Generic',
                    'language_tag' => 'en_US'
                ]
            ],
            'product_description' => [
                [
                    'value' => $product->description ?? 'Product description pending update.',
                    'language_tag' => 'en_US'
                ]
            ],
            'condition_type' => [
                [
                    'value' => 'new'
                ]
            ],
            'list_price' => [
                [
                    'value' => floatval($product->price ?? 9.99),
                    'currency' => 'USD'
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
            ]
        ];
    }
    
    // Additional helper methods for inference
    protected function inferCondition(Product $product): string
    {
        $condition = strtolower($product->condition ?? '');
        return match(true) {
            str_contains($condition, 'new') => 'new',
            str_contains($condition, 'used') => 'used_good',
            str_contains($condition, 'refurb') => 'refurbished',
            default => 'new'
        };
    }
    
    protected function estimatePrice(Product $product): float
    {
        // Use category-based price estimation
        $category = strtolower($product->category?->name ?? '');
        
        $basePrices = [
            'electronics' => 49.99,
            'clothing' => 24.99,
            'books' => 14.99,
            'tools' => 39.99,
            'home' => 29.99,
            'beauty' => 19.99,
        ];
        
        foreach ($basePrices as $cat => $price) {
            if (str_contains($category, $cat)) {
                return $price;
            }
        }
        
        return 19.99;
    }
    
    protected function generateBulletPoints(Product $product): array
    {
        $points = [];
        
        if ($product->brand) {
            $points[] = "Quality {$product->brand->name} product for reliable performance";
        }
        
        if ($product->features) {
            $points[] = $product->features;
        } else {
            $points[] = "Premium quality construction for long-lasting durability";
        }
        
        if ($product->category) {
            $points[] = "Perfect for {$product->category->name} applications";
        }
        
        $points[] = "Easy to use and maintain";
        $points[] = "Great value for money with excellent customer support";
        
        return array_slice($points, 0, 5);
    }
    
    // Include all other helper methods from original class
    protected function sanitizeText(mixed $value): string
    {
        if (!is_string($value)) {
            $value = (string) $value;
        }
        
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value);
        return trim($value);
    }
    
    protected function normalizeCondition(mixed $condition): string
    {
        $conditionMap = [
            'new' => 'new',
            'used' => 'used_good',
            'refurbished' => 'refurbished',
            'damaged' => 'used_acceptable',
            'open_box' => 'used_like_new',
        ];
        
        $normalized = strtolower(trim($condition));
        return $conditionMap[$normalized] ?? 'new';
    }
    
    protected function validateMappedAttributes(array $attributes, Product $product): void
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
    }
    
    // Add more inference methods as needed
    protected function inferMaterialFromCategory(string $category, Product $product): ?string
    {
        $materials = [
            'clothing' => 'Cotton',
            'electronics' => 'Plastic',
            'jewelry' => 'Metal',
            'furniture' => 'Wood',
            'kitchen' => 'Stainless Steel',
        ];
        
        foreach ($materials as $cat => $material) {
            if (str_contains($category, $cat)) {
                return $material;
            }
        }
        
        return null;
    }
    
    protected function inferColorFromProduct(Product $product): ?string
    {
        $text = strtolower(($product->name ?? '') . ' ' . ($product->description ?? ''));
        $colors = ['black', 'white', 'red', 'blue', 'green', 'yellow', 'silver', 'gold'];
        
        foreach ($colors as $color) {
            if (str_contains($text, $color)) {
                return ucfirst($color);
            }
        }
        
        return null;
    }
    
    protected function inferSizeFromProduct(Product $product, string $category): ?string
    {
        $text = strtolower($product->name ?? '');
        $sizes = ['small', 'medium', 'large', 'xl', 'xs'];
        
        foreach ($sizes as $size) {
            if (str_contains($text, $size)) {
                return $size;
            }
        }
        
        // Category-specific defaults
        return match(true) {
            str_contains($category, 'clothing') => 'Medium',
            str_contains($category, 'electronics') => 'Standard',
            default => null
        };
    }
    
    protected function inferCountryFromProduct(Product $product): string
    {
        // Check if product has origin information
        $text = strtolower(($product->description ?? '') . ' ' . ($product->name ?? ''));
        
        $countries = [
            'china' => 'CN',
            'usa' => 'US',
            'germany' => 'DE',
            'japan' => 'JP',
        ];
        
        foreach ($countries as $country => $code) {
            if (str_contains($text, $country)) {
                return $code;
            }
        }
        
        return 'US'; // Default
    }
    
    protected function inferCompatibility(string $category, Product $product): ?string
    {
        if (str_contains($category, 'electronics')) {
            return 'Universal';
        }
        
        if (str_contains($category, 'automotive')) {
            return 'Most Vehicles';
        }
        
        return null;
    }
    
    protected function inferTargetAudience(string $category): ?string
    {
        $audiences = [
            'toys' => 'Children',
            'beauty' => 'Adults',
            'tools' => 'Professionals',
            'books' => 'General',
        ];
        
        foreach ($audiences as $cat => $audience) {
            if (str_contains($category, $cat)) {
                return $audience;
            }
        }
        
        return 'Adults';
    }
    
    protected function inferAgeRange(string $category): ?string
    {
        if (str_contains($category, 'toy')) {
            return '3-12 years';
        }
        
        if (str_contains($category, 'baby')) {
            return '0-2 years';
        }
        
        return null;
    }
    
    protected function generateCareInstructions(string $category): ?string
    {
        $instructions = [
            'clothing' => 'Machine wash cold, tumble dry low',
            'electronics' => 'Clean with dry cloth only',
            'jewelry' => 'Clean with soft cloth, store separately',
            'kitchen' => 'Hand wash recommended, dry immediately',
        ];
        
        foreach ($instructions as $cat => $instruction) {
            if (str_contains($category, $cat)) {
                return $instruction;
            }
        }
        
        return null;
    }
    
    protected function estimateWeight(string $category): float
    {
        $weights = [
            'electronics' => 1.5,
            'books' => 0.5,
            'clothing' => 0.3,
            'tools' => 2.0,
            'jewelry' => 0.1,
        ];
        
        foreach ($weights as $cat => $weight) {
            if (str_contains($category, $cat)) {
                return $weight;
            }
        }
        
        return 1.0;
    }
    
    protected function generateWarrantyDescription(Product $product): string
    {
        if ($product->warranty) {
            return $product->warranty;
        }
        
        $category = strtolower($product->category?->name ?? '');
        
        return match(true) {
            str_contains($category, 'electronics') => '1 year manufacturer warranty',
            str_contains($category, 'appliance') => '2 year limited warranty',
            str_contains($category, 'clothing') => '30 day quality guarantee',
            default => 'Standard manufacturer warranty applies'
        };
    }
    
    protected function getGenericFallback(string $field, Product $product): mixed
    {
        // Last resort generic values based on field patterns
        if (str_contains($field, 'weight')) {
            return 1.0;
        }
        
        if (str_contains($field, 'count') || str_contains($field, 'quantity')) {
            return 1;
        }
        
        if (str_contains($field, 'length') || str_contains($field, 'width') || str_contains($field, 'height')) {
            return 10.0;
        }
        
        if (str_contains($field, 'color')) {
            return 'Assorted';
        }
        
        if (str_contains($field, 'material')) {
            return 'Mixed Materials';
        }
        
        return null;
    }
}