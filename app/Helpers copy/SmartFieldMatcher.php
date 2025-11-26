<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class SmartFieldMatcher
{
    protected $product;
    protected $schemaProperties;
    protected $productData;
    protected $semanticMappings;
    protected $requiredFields;
    protected $contextualMappings;
    protected $fieldPriorities;
    
    public function __construct(Product $product, array $schemaProperties)
    {
        $this->product = $product;
        $this->schemaProperties = $schemaProperties;
        $this->productData = $this->flattenProductData($product);
        $this->requiredFields = $this->extractRequiredFields($schemaProperties);
        $this->initializeSemanticMappings();
        $this->initializeContextualMappings();
        $this->initializeFieldPriorities();
    }

    /**
     * Enhanced product data flattening with intelligent extraction
     */
    protected function flattenProductData(Product $product): array
    {
        $data = $product->toArray();

        // Include related data with relationships
        if ($product->brand) {
            $data = array_merge($data, [
                'brand_name' => $product->brand->name,
                'brand_id' => $product->brand->id,
                'manufacturer' => $product->brand->name,
                'manufacturer_name' => $product->brand->name,
                'make' => $product->brand->name,
            ]);
        }

        if ($product->category) {
            $data = array_merge($data, [
                'category_name' => $product->category->name,
                'category_id' => $product->category->id,
                'product_type' => $product->category->name,
                'item_type' => $product->category->name,
            ]);
        }

        // Extract intelligent data from text fields
        $textData = $this->extractIntelligentData($product);
        $data = array_merge($data, $textData);

        // Include calculated/derived fields with smart defaults
        $data['package_weight'] = $data['package_weight'] ?? 
            ($data['weight'] ?? $this->estimateWeightFromCategory()) * 1.2;
        $data['shipping_weight'] = $data['shipping_weight'] ?? 
            $data['package_weight'] ?? $data['weight'] ?? 1.0;
        
        // Normalize common field variations
        $data = $this->normalizeFieldVariations($data);

        return $data;
    }


    protected function extractRequiredFields(array $schemaProperties): array
{
    $requiredFields = [];
    
    foreach ($schemaProperties as $field => $properties) {
        if (($properties['required'] ?? false) === true) {
            $requiredFields[] = $field;
        }
    }
    
    return $requiredFields;
}


    /**
     * Extract intelligent data from product text fields
     */
    protected function extractIntelligentData(Product $product): array
    {
        $extracted = [];
        $text = strtolower(($product->name ?? '') . ' ' . ($product->description ?? ''));
        
        // Extract colors
        $colors = ['black', 'white', 'red', 'blue', 'green', 'yellow', 'silver', 'gold', 'gray', 'pink', 'purple', 'orange', 'brown'];
        foreach ($colors as $color) {
            if (str_contains($text, $color)) {
                $extracted['color'] = ucfirst($color);
                $extracted['colour'] = ucfirst($color);
                break;
            }
        }
        
        // Extract sizes
        $sizes = ['xs', 'small', 'medium', 'large', 'xl', 'xxl', 'mini', 'standard', 'jumbo'];
        foreach ($sizes as $size) {
            if (str_contains($text, $size)) {
                $extracted['size'] = ucfirst($size);
                break;
            }
        }
        
        // Extract materials
        $materials = ['cotton', 'plastic', 'metal', 'wood', 'glass', 'leather', 'rubber', 'fabric', 'steel', 'aluminum'];
        foreach ($materials as $material) {
            if (str_contains($text, $material)) {
                $extracted['material'] = ucfirst($material);
                break;
            }
        }
        
        // Extract dimensions using regex
        if (preg_match('/(\d+\.?\d*)\s*x\s*(\d+\.?\d*)\s*x\s*(\d+\.?\d*)/', $text, $matches)) {
            $extracted['length'] = floatval($matches[1]);
            $extracted['width'] = floatval($matches[2]);
            $extracted['height'] = floatval($matches[3]);
            $extracted['dimensions'] = "{$matches[1]} x {$matches[2]} x {$matches[3]}";
        }
        
        // Extract weight
        if (preg_match('/(\d+\.?\d*)\s*(lbs?|pounds?|kg|kilograms?|oz|ounces?)/', $text, $matches)) {
            $weight = floatval($matches[1]);
            $unit = strtolower($matches[2]);
            
            // Convert to standard unit (lbs)
            if (str_contains($unit, 'kg')) {
                $weight *= 2.20462;
            } elseif (str_contains($unit, 'oz')) {
                $weight /= 16;
            }
            
            $extracted['weight'] = $weight;
            $extracted['item_weight'] = $weight;
        }
        
        return $extracted;
    }

    /**
     * Normalize field variations to standard names
     */
    protected function normalizeFieldVariations(array $data): array
    {
        $variations = [
            'name' => ['title', 'product_name', 'item_name'],
            'description' => ['product_description', 'long_description', 'details'],
            'price' => ['list_price', 'retail_price', 'unit_price', 'cost', 'selling_price'],
            'sku' => ['model_number', 'part_number', 'item_number'],
            'brand' => ['brand_name', 'manufacturer', 'make'],
            'category' => ['category_name', 'product_type', 'type'],
            'condition' => ['condition_type', 'item_condition', 'state'],
            'weight' => ['item_weight', 'product_weight'],
        ];
        
        foreach ($variations as $standard => $variants) {
            if (!isset($data[$standard])) {
                foreach ($variants as $variant) {
                    if (isset($data[$variant]) && !empty($data[$variant])) {
                        $data[$standard] = $data[$variant];
                        break;
                    }
                }
            }
        }
        
        return $data;
    }

    /**
     * Initialize comprehensive semantic mappings with priorities
     */
    protected function initializeSemanticMappings(): void
    {
        $this->semanticMappings = [
            // Core Amazon required fields
            'item_name' => [
                'exact' => ['item_name', 'name', 'title'],
                'semantic' => ['product_name', 'display_name', 'listing_title'],
                'fallback' => ['description', 'summary']
            ],
            
            'brand' => [
                'exact' => ['brand', 'brand_name', 'manufacturer'],
                'semantic' => ['make', 'company', 'vendor'],
                'fallback' => ['supplier', 'producer']
            ],
            
            'product_description' => [
                'exact' => ['product_description', 'description', 'long_description'],
                'semantic' => ['details', 'summary', 'overview'],
                'fallback' => ['notes', 'info', 'about']
            ],
            
            'list_price' => [
                'exact' => ['list_price', 'price', 'retail_price'],
                'semantic' => ['unit_price', 'selling_price', 'msrp'],
                'fallback' => ['cost', 'value', 'amount']
            ],
            
            'condition_type' => [
                'exact' => ['condition_type', 'condition', 'item_condition'],
                'semantic' => ['state', 'status', 'quality'],
                'fallback' => ['grade', 'level']
            ],
            
            // Product identification
            'model_number' => [
                'exact' => ['model_number', 'model', 'sku'],
                'semantic' => ['part_number', 'item_number', 'product_code'],
                'fallback' => ['id', 'reference', 'code']
            ],
            
            'part_number' => [
                'exact' => ['part_number', 'part_no', 'sku'],
                'semantic' => ['model_number', 'item_number', 'product_id'],
                'fallback' => ['reference_number', 'catalog_number']
            ],
            
            // Physical attributes
            'color' => [
                'exact' => ['color', 'colour', 'finish'],
                'semantic' => ['shade', 'hue', 'tint'],
                'fallback' => ['appearance', 'look']
            ],
            
            'material' => [
                'exact' => ['material', 'construction', 'made_of'],
                'semantic' => ['fabric', 'composition', 'build'],
                'fallback' => ['type', 'substance']
            ],
            
            'size' => [
                'exact' => ['size', 'dimensions', 'measurement'],
                'semantic' => ['scale', 'proportion', 'extent'],
                'fallback' => ['capacity', 'volume']
            ],
            
            // Weight and dimensions
            'item_weight' => [
                'exact' => ['item_weight', 'weight', 'product_weight'],
                'semantic' => ['mass', 'heaviness', 'shipping_weight'],
                'fallback' => ['package_weight', 'gross_weight']
            ],
            
            'item_length' => [
                'exact' => ['item_length', 'length', 'long'],
                'semantic' => ['l', 'len', 'longitude'],
                'fallback' => ['size_length', 'dimension_l']
            ],
            
            'item_width' => [
                'exact' => ['item_width', 'width', 'wide'],
                'semantic' => ['w', 'breadth', 'latitude'],
                'fallback' => ['size_width', 'dimension_w']
            ],
            
            'item_height' => [
                'exact' => ['item_height', 'height', 'tall'],
                'semantic' => ['h', 'altitude', 'elevation'],
                'fallback' => ['size_height', 'dimension_h']
            ],
            
            // Origin and compliance
            'country_of_origin' => [
                'exact' => ['country_of_origin', 'origin', 'made_in'],
                'semantic' => ['country', 'manufactured_in', 'produced_in'],
                'fallback' => ['location', 'source_country']
            ],
            
            // Category specific fields
            'target_audience' => [
                'exact' => ['target_audience', 'audience', 'for'],
                'semantic' => ['intended_for', 'suitable_for', 'designed_for'],
                'fallback' => ['user_type', 'customer_type']
            ],
            
            'age_range_description' => [
                'exact' => ['age_range', 'age', 'recommended_age'],
                'semantic' => ['suitable_age', 'age_group', 'for_ages'],
                'fallback' => ['minimum_age', 'target_age']
            ],
            
            // Care and maintenance
            'care_instructions' => [
                'exact' => ['care_instructions', 'care', 'maintenance'],
                'semantic' => ['cleaning', 'wash_instructions', 'upkeep'],
                'fallback' => ['handling', 'storage']
            ],
            
            // Compatibility
            'compatible_devices' => [
                'exact' => ['compatible_devices', 'compatibility', 'works_with'],
                'semantic' => ['fits', 'suitable_for', 'compatible_with'],
                'fallback' => ['supports', 'matches']
            ],
            
            // Features and benefits
            'bullet_point' => [
                'exact' => ['bullet_points', 'features', 'key_features'],
                'semantic' => ['highlights', 'benefits', 'selling_points'],
                'fallback' => ['advantages', 'qualities']
            ],
            
            // Warranty
            'warranty_description' => [
                'exact' => ['warranty_description', 'warranty', 'guarantee'],
                'semantic' => ['warranty_info', 'warranty_terms', 'coverage'],
                'fallback' => ['protection', 'assurance']
            ],
            
            // Quantities
            'unit_count' => [
                'exact' => ['unit_count', 'quantity', 'count'],
                'semantic' => ['number_of_items', 'pack_size', 'qty'],
                'fallback' => ['amount', 'total', 'pieces']
            ],
            
            'number_of_pieces' => [
                'exact' => ['number_of_pieces', 'pieces', 'piece_count'],
                'semantic' => ['parts', 'components', 'items'],
                'fallback' => ['count', 'quantity', 'total_pieces']
            ]
        ];
    }

    /**
     * Initialize contextual mappings based on product categories
     */
    protected function initializeContextualMappings(): void
    {
        $category = strtolower($this->product->category?->name ?? '');
        
        $this->contextualMappings = [];
        
        // Electronics context
        if (str_contains($category, 'electronics') || str_contains($category, 'computer')) {
            $this->contextualMappings = array_merge($this->contextualMappings, [
                'compatible_devices' => ['device_compatibility', 'system_requirements', 'os_support'],
                'connector_type' => ['connection', 'interface', 'port_type'],
                'power_source' => ['power', 'battery', 'voltage'],
                'display_size' => ['screen_size', 'monitor_size', 'display']
            ]);
        }
        
        // Clothing context
        if (str_contains($category, 'clothing') || str_contains($category, 'apparel')) {
            $this->contextualMappings = array_merge($this->contextualMappings, [
                'size_map' => ['size_chart', 'fit', 'measurements'],
                'fabric_type' => ['material', 'fabric', 'textile'],
                'closure_type' => ['fastening', 'closure', 'opening'],
                'neckline_style' => ['neckline', 'collar', 'neck_style']
            ]);
        }
        
        // Tools context
        if (str_contains($category, 'tools') || str_contains($category, 'hardware')) {
            $this->contextualMappings = array_merge($this->contextualMappings, [
                'tool_type' => ['type', 'category', 'classification'],
                'power_source' => ['powered_by', 'energy_source', 'fuel_type'],
                'grip_type' => ['handle', 'grip', 'ergonomics'],
                'blade_material' => ['blade', 'cutting_edge', 'steel_type']
            ]);
        }
        
        // Beauty context
        if (str_contains($category, 'beauty') || str_contains($category, 'cosmetic')) {
            $this->contextualMappings = array_merge($this->contextualMappings, [
                'skin_type' => ['suitable_for', 'skin_compatibility', 'for_skin'],
                'finish_type' => ['finish', 'effect', 'appearance'],
                'shade' => ['color', 'tone', 'hue'],
                'coverage' => ['opacity', 'buildable', 'intensity']
            ]);
        }
        
        // Home & Kitchen context
        if (str_contains($category, 'home') || str_contains($category, 'kitchen')) {
            $this->contextualMappings = array_merge($this->contextualMappings, [
                'room_type' => ['suitable_for', 'room', 'space'],
                'style' => ['design', 'aesthetic', 'theme'],
                'capacity' => ['volume', 'size', 'holds'],
                'dishwasher_safe' => ['cleaning', 'care', 'maintenance']
            ]);
        }
    }

    /**
     * Initialize field matching priorities
     */
    protected function initializeFieldPriorities(): void
    {
        $this->fieldPriorities = [
            'critical' => ['item_name', 'brand', 'product_description', 'list_price', 'condition_type'],
            'important' => ['model_number', 'manufacturer', 'country_of_origin', 'item_weight'],
            'useful' => ['color', 'material', 'size', 'bullet_point', 'warranty_description'],
            'optional' => ['care_instructions', 'compatible_devices', 'target_audience']
        ];
    }

    /**
     * Enhanced field matching with multiple strategies
     */
    public function findBestMatch(string $amazonField): mixed
    {
        // Strategy 1: Direct exact match
        $value = $this->findExactMatch($amazonField);
        if ($value !== null && !empty($value)) {
            return $value;
        }
        
        // Strategy 2: Semantic mapping with priorities
        $value = $this->findSemanticMatch($amazonField);
        if ($value !== null && !empty($value)) {
            return $value;
        }
        
        // Strategy 3: Contextual mapping based on product category
        $value = $this->findContextualMatch($amazonField);
        if ($value !== null && !empty($value)) {
            return $value;
        }
        
        // Strategy 4: Pattern-based fuzzy matching
        $value = $this->findPatternMatch($amazonField);
        if ($value !== null && !empty($value)) {
            return $value;
        }
        
        // Strategy 5: Intelligent inference from available data
        $value = $this->inferFieldValue($amazonField);
        if ($value !== null && !empty($value)) {
            return $value;
        }
        
        return null;
    }

    /**
     * Find exact field matches
     */
    protected function findExactMatch(string $amazonField): mixed
    {
        // Direct field name match
        if (isset($this->productData[$amazonField])) {
            return $this->productData[$amazonField];
        }
        
        // Check common Amazon field variations
        $variations = [
            $amazonField,
            str_replace('_', '', $amazonField),
            str_replace('_', '-', $amazonField),
            Str::camel($amazonField),
            Str::studly($amazonField)
        ];
        
        foreach ($variations as $variation) {
            if (isset($this->productData[$variation])) {
                return $this->productData[$variation];
            }
        }
        
        return null;
    }

    /**
     * Find semantic matches using predefined mappings
     */
    protected function findSemanticMatch(string $amazonField): mixed
    {
        if (!isset($this->semanticMappings[$amazonField])) {
            return null;
        }
        
        $mappings = $this->semanticMappings[$amazonField];
        
        // Try exact matches first
        foreach ($mappings['exact'] ?? [] as $field) {
            if (isset($this->productData[$field]) && !empty($this->productData[$field])) {
                return $this->productData[$field];
            }
        }
        
        // Try semantic matches
        foreach ($mappings['semantic'] ?? [] as $field) {
            if (isset($this->productData[$field]) && !empty($this->productData[$field])) {
                return $this->productData[$field];
            }
        }
        
        // Try fallback matches
        foreach ($mappings['fallback'] ?? [] as $field) {
            if (isset($this->productData[$field]) && !empty($this->productData[$field])) {
                return $this->productData[$field];
            }
        }
        
        return null;
    }

    /**
     * Find contextual matches based on product category
     */
    protected function findContextualMatch(string $amazonField): mixed
    {
        if (!isset($this->contextualMappings[$amazonField])) {
            return null;
        }
        
        foreach ($this->contextualMappings[$amazonField] as $field) {
            if (isset($this->productData[$field]) && !empty($this->productData[$field])) {
                return $this->productData[$field];
            }
        }
        
        return null;
    }

    /**
     * Enhanced pattern matching with scoring
     */
    protected function findPatternMatch(string $amazonField): mixed
    {
        $amazonKeywords = $this->extractKeywords($amazonField);
        $bestMatch = null;
        $bestScore = 0;
        
        foreach ($this->productData as $key => $value) {
            if (empty($value)) continue;
            
            $score = $this->calculateMatchScore($amazonKeywords, $key, $value);
            
            if ($score > $bestScore && $score >= 0.3) { // Minimum confidence threshold
                $bestScore = $score;
                $bestMatch = $value;
            }
        }
        
        return $bestMatch;
    }

    /**
     * Calculate match score between Amazon field and product field
     */
    protected function calculateMatchScore(array $amazonKeywords, string $productField, mixed $value): float
    {
        $productKeywords = $this->extractKeywords($productField);
        
        // Keyword intersection score
        $intersection = array_intersect($amazonKeywords, $productKeywords);
        $keywordScore = count($intersection) / max(count($amazonKeywords), 1);
        
        // Semantic similarity bonus
        $semanticScore = $this->calculateSemanticSimilarity($amazonKeywords, $productKeywords);
        
        // Field importance weighting
        $importanceWeight = $this->getFieldImportanceWeight($productField);
        
        // Value quality score (non-empty, reasonable length)
        $valueScore = $this->calculateValueQuality($value);
        
        return ($keywordScore * 0.4 + $semanticScore * 0.3 + $importanceWeight * 0.2 + $valueScore * 0.1);
    }

    /**
     * Calculate semantic similarity between keyword sets
     */
    protected function calculateSemanticSimilarity(array $keywords1, array $keywords2): float
    {
        $synonyms = [
            'name' => ['title', 'label', 'product'],
            'price' => ['cost', 'value', 'amount', 'retail'],
            'weight' => ['mass', 'heavy', 'light'],
            'color' => ['colour', 'shade', 'hue'],
            'size' => ['dimension', 'scale', 'measurement'],
            'brand' => ['manufacturer', 'make', 'company'],
            'model' => ['version', 'type', 'variant'],
            'description' => ['detail', 'info', 'summary']
        ];
        
        $score = 0;
        foreach ($keywords1 as $keyword1) {
            foreach ($keywords2 as $keyword2) {
                if ($keyword1 === $keyword2) {
                    $score += 1.0;
                } else {
                    // Check synonyms
                    foreach ($synonyms as $concept => $relatedWords) {
                        if (in_array($keyword1, $relatedWords) && in_array($keyword2, $relatedWords)) {
                            $score += 0.7;
                            break;
                        }
                    }
                }
            }
        }
        
        return $score / max(count($keywords1), count($keywords2), 1);
    }

    /**
     * Get field importance weight
     */
    protected function getFieldImportanceWeight(string $field): float
    {
        foreach ($this->fieldPriorities as $priority => $fields) {
            if (in_array($field, $fields)) {
                return match($priority) {
                    'critical' => 1.0,
                    'important' => 0.8,
                    'useful' => 0.6,
                    'optional' => 0.4,
                    default => 0.3
                };
            }
        }
        
        return 0.3;
    }

    /**
     * Calculate value quality score
     */
    protected function calculateValueQuality(mixed $value): float
    {
        if (empty($value)) return 0.0;
        
        if (is_string($value)) {
            $length = strlen($value);
            if ($length < 2) return 0.2;
            if ($length > 1000) return 0.7; // Very long might be less focused
            return min(1.0, $length / 100); // Optimal around 100 chars
        }
        
        if (is_numeric($value)) {
            return $value > 0 ? 1.0 : 0.1;
        }
        
        return 0.8; // Other types (arrays, objects)
    }

    /**
     * Intelligent field value inference
     */
    protected function inferFieldValue(string $amazonField): mixed
    {
        $category = strtolower($this->product->category?->name ?? '');
        $name = strtolower($this->product->name ?? '');
        $description = strtolower($this->product->description ?? '');
        
        return match($amazonField) {
            'target_audience' => $this->inferTargetAudience($category, $name),
            'age_range_description' => $this->inferAgeRange($category, $name),
            'compatible_devices' => $this->inferCompatibility($category, $name),
            'power_source' => $this->inferPowerSource($name, $description),
            'style' => $this->inferStyle($name, $description),
            'occasion' => $this->inferOccasion($category, $name),
            'season' => $this->inferSeason($name, $description),
            'pattern' => $this->inferPattern($name, $description),
            'closure_type' => $this->inferClosureType($category, $name),
            'heel_type' => $this->inferHeelType($category, $name),
            'collar_style' => $this->inferCollarStyle($category, $name),
            default => null
        };
    }

    /**
     * Enhanced field confidence calculation
     */
    public function getFieldConfidence(string $field): float
    {
        $value = $this->findExactMatch($field);
        if ($value !== null) return 1.0;
        
        $value = $this->findSemanticMatch($field);
        if ($value !== null) return 0.9;
        
        $value = $this->findContextualMatch($field);
        if ($value !== null) return 0.8;
        
        $value = $this->findPatternMatch($field);
        if ($value !== null) return 0.6;
        
        $value = $this->inferFieldValue($field);
        if ($value !== null) return 0.4;
        
        return 0.0;
    }

    /**
     * Get comprehensive field mapping report
     */
    public function getMappingReport(): array
    {
        $report = [
            'critical_fields' => [],
            'important_fields' => [],
            'useful_fields' => [],
            'optional_fields' => [],
            'unmapped_fields' => [],
            'confidence_scores' => []
        ];
        
        foreach ($this->schemaProperties as $field => $config) {
            $confidence = $this->getFieldConfidence($field);
            $value = $this->findBestMatch($field);
            
            $fieldInfo = [
                'field' => $field,
                'confidence' => $confidence,
                'has_value' => $value !== null,
                'required' => $config['required'] ?? false
            ];
            
            $report['confidence_scores'][$field] = $confidence;
            
            if ($confidence >= 0.8) {
                $priority = $this->getFieldPriority($field);
                $report[$priority . '_fields'][] = $fieldInfo;
            } else {
                $report['unmapped_fields'][] = $fieldInfo;
            }
        }
        
        return $report;
    }

    /**
     * Get field priority category
     */
    protected function getFieldPriority(string $field): string
    {
        foreach ($this->fieldPriorities as $priority => $fields) {
            if (in_array($field, $fields)) {
                return $priority;
            }
        }
        return 'optional';
    }

    // Inference helper methods
    protected function inferTargetAudience(string $category, string $name): ?string
    {
        if (str_contains($category, 'baby') || str_contains($name, 'baby')) return 'Babies';
        if (str_contains($category, 'child') || str_contains($name, 'kid')) return 'Children';
        if (str_contains($category, 'teen')) return 'Teenagers';
        if (str_contains($category, 'men')) return 'Men';
        if (str_contains($category, 'women')) return 'Women';
        return 'Adults';
    }
    
    protected function inferAgeRange(string $category, string $name): ?string
    {
        if (str_contains($category, 'baby')) return '0-2 years';
        if (str_contains($category, 'toddler')) return '1-3 years';
        if (str_contains($category, 'child')) return '3-12 years';
        if (str_contains($category, 'teen')) return '13-17 years';
        return null;
    }
    
    protected function inferCompatibility(string $category, string $name): ?string
    {
        if (str_contains($category, 'electronic')) return 'Universal';
        if (str_contains($name, 'iphone')) return 'iPhone';
        if (str_contains($name, 'android')) return 'Android';
        if (str_contains($name, 'usb')) return 'USB Compatible Devices';
        return null;
    }
    
    protected function inferPowerSource(string $name, string $description): ?string
    {
        $text = $name . ' ' . $description;
        if (str_contains($text, 'battery')) return 'Battery';
        if (str_contains($text, 'rechargeable')) return 'Rechargeable Battery';
        if (str_contains($text, 'plug')) return 'AC Power';
        if (str_contains($text, 'solar')) return 'Solar';
        return null;
    }
    
    protected function inferStyle(string $name, string $description): ?string
    {
        $text = $name . ' ' . $description;
        $styles = ['modern', 'classic', 'vintage', 'contemporary', 'traditional', 'minimalist'];
        foreach ($styles as $style) {
            if (str_contains($text, $style)) return ucfirst($style);
        }
        return null;
    }
    
    protected function inferOccasion(string $category, string $name): ?string
    {
        if (str_contains($category, 'formal')) return 'Formal';
        if (str_contains($category, 'casual')) return 'Casual';
        if (str_contains($name, 'wedding')) return 'Wedding';
        if (str_contains($name, 'party')) return 'Party';
        return null;
    }
    
    protected function inferSeason(string $name, string $description): ?string
    {
        $text = $name . ' ' . $description;
        if (str_contains($text, 'winter') || str_contains($text, 'warm')) return 'Winter';
        if (str_contains($text, 'summer') || str_contains($text, 'cool')) return 'Summer';
        if (str_contains($text, 'spring')) return 'Spring';
        if (str_contains($text, 'fall') || str_contains($text, 'autumn')) return 'Fall';
        return null;
    }
    
    protected function inferPattern(string $name, string $description): ?string
    {
        $text = $name . ' ' . $description;
        $patterns = ['striped', 'polka dot', 'floral', 'plaid', 'solid', 'geometric'];
        foreach ($patterns as $pattern) {
            if (str_contains($text, $pattern)) return ucwords($pattern);
        }
        return null;
    }
    
    protected function inferClosureType(string $category, string $name): ?string
    {
        if (str_contains($category, 'shoe')) {
            if (str_contains($name, 'lace')) return 'Lace-up';
            if (str_contains($name, 'slip')) return 'Slip-on';
            if (str_contains($name, 'velcro')) return 'Hook and Loop';
            if (str_contains($name, 'buckle')) return 'Buckle';
        }
        if (str_contains($category, 'clothing')) {
            if (str_contains($name, 'zipper') || str_contains($name, 'zip')) return 'Zipper';
            if (str_contains($name, 'button')) return 'Button';
            if (str_contains($name, 'snap')) return 'Snap';
        }
        return null;
    }
    
    protected function inferHeelType(string $category, string $name): ?string
    {
        if (!str_contains($category, 'shoe')) return null;
        
        if (str_contains($name, 'flat')) return 'Flat';
        if (str_contains($name, 'high heel')) return 'High Heel';
        if (str_contains($name, 'wedge')) return 'Wedge';
        if (str_contains($name, 'platform')) return 'Platform';
        if (str_contains($name, 'stiletto')) return 'Stiletto';
        return null;
    }
    
    protected function inferCollarStyle(string $category, string $name): ?string
    {
        if (!str_contains($category, 'shirt') && !str_contains($category, 'top')) return null;
        
        if (str_contains($name, 'crew')) return 'Crew Neck';
        if (str_contains($name, 'v-neck') || str_contains($name, 'vneck')) return 'V-Neck';
        if (str_contains($name, 'turtleneck')) return 'Turtleneck';
        if (str_contains($name, 'polo')) return 'Polo';
        if (str_contains($name, 'scoop')) return 'Scoop Neck';
        return null;
    }

    /**
     * Enhanced keyword extraction with stop words and stemming
     */
    protected function extractKeywords(string $field): array
    {
        $stopWords = ['the', 'and', 'for', 'with', 'of', 'to', 'in', 'on', 'at', 'by', 'is', 'are', 'was', 'were'];
        
        // Split by common separators
        $words = preg_split('/[_\-\s\.\,\;\:]+/', strtolower($field));
        
        // Filter out stop words and short words
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });
        
        // Add stemmed versions (simple stemming)
        $stemmed = [];
        foreach ($keywords as $keyword) {
            $stemmed[] = $keyword;
            
            // Simple plural handling
            if (str_ends_with($keyword, 's') && strlen($keyword) > 3) {
                $stemmed[] = substr($keyword, 0, -1);
            }
            
            // Simple past tense handling
            if (str_ends_with($keyword, 'ed') && strlen($keyword) > 4) {
                $stemmed[] = substr($keyword, 0, -2);
            }
            
            // Simple -ing handling
            if (str_ends_with($keyword, 'ing') && strlen($keyword) > 5) {
                $stemmed[] = substr($keyword, 0, -3);
            }
        }
        
        return array_unique($stemmed);
    }

    /**
     * Estimate weight from category when not available
     */
    protected function estimateWeightFromCategory(): float
    {
        $category = strtolower($this->product->category?->name ?? '');
        
        $weightEstimates = [
            'electronics' => 2.0,
            'phone' => 0.3,
            'laptop' => 4.0,
            'tablet' => 1.0,
            'book' => 0.5,
            'clothing' => 0.5,
            'shoes' => 1.5,
            'jewelry' => 0.1,
            'watch' => 0.2,
            'tools' => 3.0,
            'kitchen' => 2.5,
            'furniture' => 10.0,
            'toy' => 1.0,
            'beauty' => 0.3,
            'health' => 0.5,
        ];
        
        foreach ($weightEstimates as $cat => $weight) {
            if (str_contains($category, $cat)) {
                return $weight;
            }
        }
        
        return 1.0; // Default weight
    }

    /**
     * Validate required fields and provide missing field suggestions
     */
    public function validateRequiredFields(): array
    {
        $validation = [
            'missing' => [],
            'suggestions' => [],
            'confidence_low' => []
        ];
        
        foreach ($this->requiredFields as $field) {
            $confidence = $this->getFieldConfidence($field);
            $value = $this->findBestMatch($field);
            
            if ($value === null || empty($value)) {
                $validation['missing'][] = $field;
                $validation['suggestions'][$field] = $this->getSuggestionsForField($field);
            } elseif ($confidence < 0.6) {
                $validation['confidence_low'][] = [
                    'field' => $field,
                    'confidence' => $confidence,
                    'value' => $value
                ];
            }
        }
        
        return $validation;
    }

    /**
     * Get suggestions for improving field mapping
     */
    public function getSuggestionsForField(string $field): array
    {
        $suggestions = [];
        
        // Check what fields are available that might be related
        $relatedFields = [];
        $fieldKeywords = $this->extractKeywords($field);
        
        foreach (array_keys($this->productData) as $productField) {
            $productKeywords = $this->extractKeywords($productField);
            $intersection = array_intersect($fieldKeywords, $productKeywords);
            
            if (!empty($intersection)) {
                $relatedFields[] = [
                    'field' => $productField,
                    'value' => $this->productData[$productField],
                    'similarity' => count($intersection) / max(count($fieldKeywords), 1)
                ];
            }
        }
        
        // Sort by similarity
        usort($relatedFields, function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });
        
        $suggestions['related_fields'] = array_slice($relatedFields, 0, 3);
        $suggestions['semantic_options'] = $this->semanticMappings[$field] ?? [];
        $suggestions['fallback_strategy'] = $this->getFallbackStrategy($field);
        
        return $suggestions;
    }

    /**
     * Get fallback strategy suggestions for a field
     */
    protected function getFallbackStrategy(string $field): array
    {
        return match($field) {
            'item_name' => [
                'strategy' => 'Use category + brand combination',
                'example' => "Quality {$this->product->category?->name} by {$this->product->brand?->name}"
            ],
            'brand' => [
                'strategy' => 'Extract from product name or use Generic',
                'example' => 'Generic or inferred from product title'
            ],
            'product_description' => [
                'strategy' => 'Generate from available product data',
                'example' => 'Combine name, category, and features'
            ],
            'list_price' => [
                'strategy' => 'Use category-based estimation',
                'example' => 'Estimate based on product category'
            ],
            'condition_type' => [
                'strategy' => 'Default to new condition',
                'example' => 'new'
            ],
            default => [
                'strategy' => 'Use schema defaults or intelligent inference',
                'example' => 'Context-aware fallback values'
            ]
        };
    }

    /**
     * Get optimization recommendations
     */
    public function getOptimizationRecommendations(): array
    {
        $recommendations = [];
        
        // Check for fields that could be improved
        foreach ($this->schemaProperties as $field => $config) {
            $confidence = $this->getFieldConfidence($field);
            $value = $this->findBestMatch($field);
            
            if ($confidence < 0.8 && $confidence > 0.2) {
                $recommendations[] = [
                    'field' => $field,
                    'current_confidence' => $confidence,
                    'current_value' => $value,
                    'improvement_suggestions' => $this->getImprovementSuggestions($field, $confidence)
                ];
            }
        }
        
        return $recommendations;
    }

    /**
     * Get specific improvement suggestions for a field
     */
    protected function getImprovementSuggestions(string $field, float $confidence): array
    {
        $suggestions = [];
        
        if ($confidence < 0.4) {
            $suggestions[] = 'Consider adding this field to your product data structure';
            $suggestions[] = 'Use fallback values based on product category';
        } elseif ($confidence < 0.6) {
            $suggestions[] = 'Current mapping has low confidence - verify the matched value';
            $suggestions[] = 'Consider using more specific field names in product data';
        } else {
            $suggestions[] = 'Good match found but could be more precise';
            $suggestions[] = 'Consider enriching product data for this field';
        }
        
        return $suggestions;
    }

    /**
     * Export mapping configuration for reuse
     */
    public function exportMappingConfiguration(): array
    {
        $config = [
            'product_id' => $this->product->id,
            'category' => $this->product->category?->name,
            'successful_mappings' => [],
            'failed_mappings' => [],
            'confidence_scores' => [],
            'timestamp' => now()
        ];
        
        foreach ($this->schemaProperties as $field => $properties) {
            $confidence = $this->getFieldConfidence($field);
            $value = $this->findBestMatch($field);
            
            $config['confidence_scores'][$field] = $confidence;
            
            if ($confidence >= 0.6 && $value !== null) {
                $config['successful_mappings'][$field] = [
                    'value' => $value,
                    'confidence' => $confidence,
                    'strategy' => $this->getUsedStrategy($field)
                ];
            } else {
                $config['failed_mappings'][$field] = [
                    'confidence' => $confidence,
                    'suggestions' => $this->getSuggestionsForField($field)
                ];
            }
        }
        
        return $config;
    }

    /**
     * Determine which strategy was used for successful mapping
     */
    protected function getUsedStrategy(string $field): string
    {
        if ($this->findExactMatch($field) !== null) return 'exact_match';
        if ($this->findSemanticMatch($field) !== null) return 'semantic_match';
        if ($this->findContextualMatch($field) !== null) return 'contextual_match';
        if ($this->findPatternMatch($field) !== null) return 'pattern_match';
        if ($this->inferFieldValue($field) !== null) return 'intelligent_inference';
        return 'unknown';
    }
}
?>