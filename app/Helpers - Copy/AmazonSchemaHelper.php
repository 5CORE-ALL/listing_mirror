<?php

namespace App\Helpers;

use App\Models\Product;
use App\Helpers\SmartFieldMatcher;
use Illuminate\Support\Facades\Log;
use JsonSchema\Validator;
use JsonSchema\Constraints\Constraint;

class AmazonSchemaHelper
{

   /**
     * Map product data to Amazon schema format
     *
     * @param object $product - Your product object
     * @param array $schema - Complete schema array
     * @param string $schemaV1 - Schema URL for validation rules
     * @return array - Mapped Amazon format
     */
public function ValidataData($data, $schemaV1)
{
    // Decode JSON if it's a string
    $dataObject = is_string($data) ? json_decode($data) : (object) $data;
    $schemaObject = is_string($schemaV1) ? json_decode($schemaV1) : (object) $schemaV1;

    // Initialize validator
    $validator = new Validator;
    $validator->validate($dataObject, $schemaObject, Constraint::CHECK_MODE_APPLY_DEFAULTS);

    // Collect errors
    $errors = [];
    foreach ($validator->getErrors() as $error) {
        $errors[] = [
            'property' => $error['property'],
            'message' => $error['message']
        ];
    }

    // Return result
    return [
        'valid' => $validator->isValid(),
        'errors' => $errors
    ];
}


public function mapToAmazonSchema($product, array $schema, array $schemaV1): array
{
    // Extract required attributes from schemaV1
    $required = $schemaV1['required'] ?? [];
    // Initialize the mapped attributes array
    $mappedAttributes = [];

    // Example mapping for known attributes
    $mappedAttributes['item_name'] = [[
        'value' => $product->name,
        'language_tag' => 'en_US',
        'marketplace_id' => 'ATVPDKIKX0DER'
    ]];

    $mappedAttributes['brand'] = [[
        'value' => '5 Core',
        'language_tag' => 'en_US',
        'marketplace_id' => 'ATVPDKIKX0DER'
    ]];

    $mappedAttributes['condition_type'] = [[
        'value' => 'new_new',
        'language_tag' => 'en_US',
        'marketplace_id' => 'ATVPDKIKX0DER'
    ]];

    // Add placeholders for other required attributes not yet mapped
    foreach ($required as $attribute) {
        if (!array_key_exists($attribute, $mappedAttributes)) {
            $mappedAttributes[$attribute] = [[
                'value' => '',
                'language_tag' => 'en_US',
                'marketplace_id' => 'ATVPDKIKX0DER'
            ]];
        }
    }

    return $mappedAttributes;
}

public function addIssues(array &$payload, array $issues, array $schema)
{
    foreach ($issues as $issue) {
        foreach ($issue['attributeNames'] as $attributeName) {
            // Only add if not already present in payload
            if (!array_key_exists($attributeName, $payload)) {
                $payload[$attributeName] = [[
                    'value' => "new_new",
                    'language_tag' => 'en_US',
                    'marketplace_id' => 'ATVPDKIKX0DER'
                ]];
            }
        }
    }
    return $payload;
}

public function getFallbackValue(string $attributeName, array $schema): string
{
    foreach ($schema['propertyGroups'] ?? [] as $group) {
        if (isset($group['properties'][$attributeName]['examples'][0])) {
            return $group['properties'][$attributeName]['examples'][0];
        }
    }

    // Default fallback if no example found
    return 'N/A';
}

        public function getRequiredFields(array $productTypeDefinition): array
{
    $required = [];

    foreach ($productTypeDefinition['propertyGroups'] ?? [] as $group) {
        foreach ($group['properties'] ?? [] as $propName => $prop) {
            if (!empty($prop['required'])) {
                $required[] = $propName;
            }
        }
    }

    return array_unique($required);
}


    public function getConditionallyRequiredFields(array $productTypeDefinition): array
{
    $conditional = [];

    foreach ($productTypeDefinition['propertyGroups'] ?? [] as $group) {
        foreach ($group['properties'] ?? [] as $propName => $prop) {
            $type = $prop['conditionalRequirement']['type'] ?? null;

            if (in_array($type, [
                'REQUIRED_FOR_LISTING',
                'REQUIRED_FOR_VALIDATION',
                'REQUIRED_FOR_UPDATE',
                'CONDITIONALLY_REQUIRED'
            ])) {
                $conditional[] = $propName;
            }
        }
    }

    return array_unique($conditional);
}

public function getDraftStructure(array $productTypeDefinition): array
{
    $structure = [];

    foreach ($productTypeDefinition['propertyGroups'] ?? [] as $group) {
        foreach ($group['properties'] ?? [] as $propName => $prop) {
            if ($prop['type'] === 'array' && isset($prop['items']['required'])) {
                $structure[$propName] = $prop['items']['required'];
            } elseif ($prop['type'] === 'object' && isset($prop['required'])) {
                $structure[$propName] = $prop['required'];
            }
        }
    }

    return $structure;
}

public function getAttributeHints(array $productTypeDefinition): array
{
    $hints = [];

    foreach ($productTypeDefinition['propertyGroups'] ?? [] as $group) {
        foreach ($group['properties'] ?? [] as $propName => $prop) {
            $hints[$propName] = [
                'examples' => $prop['examples'] ?? [],
                'constraints' => $prop['constraints'] ?? [],
                'format' => $prop['format'] ?? null,
                'dataType' => $prop['dataType'] ?? $prop['type'] ?? null
            ];
        }
    }

    return $hints;
}



// =============================================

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

    

    public function extractRequiredAttributes(array $productTypeDefinition): array
{
    $required = [];

    foreach ($productTypeDefinition['propertyGroups'] ?? [] as $group) {
        foreach ($group['properties'] ?? [] as $propName => $prop) {
            $isRequired = $prop['required'] ?? false;
            $isConditional = isset($prop['conditionalRequirement']['type']) &&
                             $prop['conditionalRequirement']['type'] === 'REQUIRED_FOR_LISTING';

            if ($isRequired || $isConditional) {
                $required[] = $propName;
            }
        }
    }

    return array_unique($required);
}
public function analyzeSchema(array $productTypeDefinition): array
{
    $attributes = [];
    
        foreach ($productTypeDefinition['properties'] ?? [] as $propName => $prop) {
            $attributes[$propName] = [
                'required' => $prop['required'] ?? false,
                'conditional' => $prop['conditionalRequirement']['type'] ?? null,
                'dataType' => $prop['dataType'] ?? null,
                'format' => $prop['format'] ?? null,
                'constraints' => $prop['constraints'] ?? [],
            ];
        }
    

    return $attributes;
}

    /**
     * 
     * Extract all property names from all property groups
     *
     * @param array $propertyGroups
     * @return array
     */

    private function extractAllProperties($propertyGroups)
    {
        $allProperties = [];
        
        foreach ($propertyGroups as $groupName => $group) {
            if (isset($group['propertyNames']) && is_array($group['propertyNames'])) {
                $allProperties = array_merge($allProperties, $group['propertyNames']);
            }
        }
        
        return array_unique($allProperties);
    }
    
    /**
     * Map a product field to Amazon property
     * This is where you define your field mapping logic
     *
     * @param object $product
     * @param string $amazonProperty
     * @return mixed|null
     */
private function mapProductFieldToAmazonProperty($product, $amazonProperty)
{
    dd($amazonProperty);
    $fieldMappings = [
        'item_name' => 'name',
        'brand' => 'brand',
        'product_description' => 'description',
        'list_price' => 'price',
        'item_weight' => 'weight',
        'color' => 'color',
        'size' => 'size',
        'material' => 'material',
        'model_number' => 'model',
        'manufacturer' => 'manufacturer',
        'country_of_origin' => 'country_of_origin',
        // Add more mappings as needed
    ];
    
    // Check if we have a direct mapping
    if (isset($fieldMappings[$amazonProperty])) {
        $productField = $fieldMappings[$amazonProperty];
        $value = $this->getProductValue($product, $productField);
        
        // Apply specific formatting for Amazon requirements
        return $this->formatForAmazon($amazonProperty, $value, $product);
    }
    
    // Try direct property name match
    if ($this->hasProductValue($product, $amazonProperty)) {
        $value = $this->getProductValue($product, $amazonProperty);
        return $this->formatForAmazon($amazonProperty, $value, $product);
    }
    
    return null;
}


/**
 * Format values according to Amazon's specific requirements
 */
private function formatForAmazon($property, $value, $product)
{
    if ($value === null) {
        return null;
    }
    
    switch ($property) {
        case 'item_weight':
            return $this->formatWeight($value);
            
        case 'item_name':
            return $this->formatTitle($value);
            
        case 'brand':
            return $this->formatBrand($value);
            
        case 'product_description':
            return $this->formatDescription($value);
            
        case 'list_price':
            return $this->formatPrice($value);
            
        default:
            return $value;
    }
}

/**
 * Format weight for Amazon (convert to proper unit structure)
 */
private function formatWeight($weight)
{
    if (is_numeric($weight)) {
        // Amazon expects weight in pounds with unit specification
        // Convert grams to pounds if needed, or ensure proper format
        return [
            'value' => (float)$weight,
            'unit' => 'GR' // Grams - adjust based on your unit
        ];
    }
    
    return $weight;
}

/**
 * Format title for Amazon requirements
 */
private function formatTitle($title)
{
    // Remove any special characters that Amazon might reject
    $cleanTitle = preg_replace('/[^\x20-\x7E]/', '', $title);
    
    // Remove extra spaces
    $cleanTitle = preg_replace('/\s+/', ' ', $cleanTitle);
    
    // Trim to Amazon's recommended length (typically 200 chars)
    $cleanTitle = trim($cleanTitle);
    if (strlen($cleanTitle) > 200) {
        $cleanTitle = substr($cleanTitle, 0, 197) . '...';
    }
    
    return $cleanTitle;
}

/**
 * Format brand name for Amazon
 */
private function formatBrand($brand)
{
    $cleanBrand = trim($brand);
    
    // Remove any special characters
    $cleanBrand = preg_replace('/[^\w\s\-&]/', '', $cleanBrand);
    
    // Ensure brand meets Amazon's requirements
    if (empty($cleanBrand)) {
        return 'Generic'; // Fallback if brand is empty
    }
    
    return $cleanBrand;
}

/**
 * Format description for Amazon (remove HTML, clean text)
 */
private function formatDescription($description)
{
    if (empty($description)) {
        return null;
    }
    
    // Remove all HTML tags
    $cleanDescription = strip_tags($description);
    
    // Remove unicode characters and special formatting
    $cleanDescription = preg_replace('/\p{C}+/u', ' ', $cleanDescription);
    
    // Remove extra whitespace
    $cleanDescription = preg_replace('/\s+/', ' ', $cleanDescription);
    
    // Trim and limit length (Amazon typically allows 2000 chars)
    $cleanDescription = trim($cleanDescription);
    if (strlen($cleanDescription) > 2000) {
        $cleanDescription = substr($cleanDescription, 0, 1997) . '...';
    }
    
    return $cleanDescription;
}

/**
 * Format price for Amazon
 */
private function formatPrice($price)
{
    if (is_numeric($price)) {
        return [
            'Amount' => number_format($price, 2, '.', ''),
            'CurrencyCode' => 'USD' // Adjust based on your marketplace
        ];
    }
    
    return $price;
}

/**
 * Extract bullet points from description for Amazon's bullet_points field
 */
private function getBulletPoints($product)
{
    $description = $this->getProductValue($product, 'description');
    if (!$description) return null;
    
    $bullets = [];
    $cleanDesc = strip_tags($description);
    
    // Split into sentences or paragraphs
    $sentences = preg_split('/(?<=[.!?])\s+/', $cleanDesc);
    
    // Take first 5 meaningful sentences as bullet points
    foreach ($sentences as $sentence) {
        $sentence = trim($sentence);
        if (strlen($sentence) > 10 && strlen($sentence) < 500) {
            $bullets[] = $sentence;
            if (count($bullets) >= 5) break;
        }
    }
    
    return !empty($bullets) ? $bullets : null;
}

/**
 * Get product dimensions if available
 */
private function getProductDimensions($product)
{
    // Implement based on your product data structure
    $length = $this->getProductValue($product, 'length');
    $width = $this->getProductValue($product, 'width');
    $height = $this->getProductValue($product, 'height');
    
    if ($length && $width && $height) {
        return [
            'length' => ['value' => $length, 'unit' => 'CM'],
            'width' => ['value' => $width, 'unit' => 'CM'],
            'height' => ['value' => $height, 'unit' => 'CM']
        ];
    }
    
    return null;
}



    /**
     * Advanced Image Handling Methods
     */
    
    private function getMainImageLocator($product)
    {
        // Check if thumbnail relation is loaded
        if (isset($product->thumbnail) && $product->thumbnail) {
            return [
                'link' => [
                    'resource' => $product->thumbnail->external_link,
                    'verb' => 'GET'
                ]
            ];
        }
        
        // Try to get from photos field
        $photos = $this->getProductPhotos($product);
        if (!empty($photos)) {
            return [
                'link' => [
                    'resource' => $photos[0],
                    'verb' => 'GET'
                ]
            ];
        }
        
        return null;
    }
    
    private function getOtherImageLocator($product, $index)
    {
        $photos = $this->getProductPhotos($product);
        
        // Index is 1-based, but array is 0-based. Also skip main image (index 0)
        $arrayIndex = $index; // Since we want other images, main is at 0, others start at 1
        
        if (isset($photos[$arrayIndex])) {
            return [
                'link' => [
                    'resource' => $photos[$arrayIndex],
                    'verb' => 'GET'
                ]
            ];
        }
        
        return null;
    }
    
    private function getSwatchImageLocator($product)
    {
        // For swatch, look for color-specific images or use main image
        $photos = $this->getProductPhotos($product);
        
        // Use last image as swatch or main image if only one
        if (!empty($photos)) {
            $swatchIndex = count($photos) > 1 ? count($photos) - 1 : 0;
            return [
                'link' => [
                    'resource' => $photos[$swatchIndex],
                    'verb' => 'GET'
                ]
            ];
        }
        
        return null;
    }
    
    private function getProductPhotos($product)
    {
        $photos = $this->getProductValue($product, 'photos');
        if (!$photos) return [];
        
        // Photos are stored as comma-separated IDs: "5809,5810,5811,5812"
        $photoIds = explode(',', $photos);
        $photoUrls = [];
        
        foreach ($photoIds as $photoId) {
            // You'll need to implement photo ID to URL conversion
            // For now, create a placeholder URL structure
            $photoUrls[] = $this->convertPhotoIdToUrl(trim($photoId));
        }
        
        return array_filter($photoUrls); // Remove any null/empty URLs
    }
    
    private function convertPhotoIdToUrl($photoId)
    {
        // You'll need to implement this based on your Upload model
        // This is a placeholder - you should query your uploads table
        // or use your existing photo URL generation logic
        
        // Example implementation:
        // $upload = \App\Models\Upload::find($photoId);
        // return $upload ? $upload->external_link : null;
        
        return null; // Placeholder - implement based on your system
    }
    
    /**
     * Variation Handling Methods
     */
    
    private function getParentageLevel($product)
    {
        $variantProduct = $this->getProductValue($product, 'variant_product');
        
        if ($variantProduct) {
            // Check if this is a parent or child
            $variations = $this->getProductValue($product, 'variations');
            $choiceOptions = $this->getProductValue($product, 'choice_options');
            
            // If it has variations/choice_options, it's likely a parent
            if ($variations !== '[]' || $choiceOptions !== '[]') {
                return 'parent';
            } else {
                return 'child';
            }
        }
        
        return 'standalone';
    }
    
    private function getChildParentSku($product)
    {
        $parentageLevel = $this->getParentageLevel($product);
        
        if ($parentageLevel === 'child') {
            // You'll need to implement logic to find parent SKU
            // This depends on how your variation system works
            return $this->findParentSku($product);
        }
        
        return null;
    }
    
    private function getVariationTheme($product)
    {
        $choiceOptions = $this->getProductValue($product, 'choice_options');
        
        if ($choiceOptions && $choiceOptions !== '[]') {
            $options = json_decode($choiceOptions, true);
            if (is_array($options) && !empty($options)) {
                // Map your choice options to Amazon variation themes
                return $this->mapToAmazonVariationTheme($options);
            }
        }
        
        return null;
    }
    
    private function findParentSku($product)
    {
        // Placeholder - implement based on your variation structure
        // You might need to query parent products or use a specific field
        return null;
    }
    
    private function mapToAmazonVariationTheme($choiceOptions)
    {
        // Map your internal variation types to Amazon's variation themes
        $themeMap = [
            'color' => 'Color',
            'size' => 'Size',
            'style' => 'Style',
            'pattern' => 'Pattern',
            'material' => 'Material'
        ];
        
        $themes = [];
        foreach ($choiceOptions as $option) {
            if (isset($option['attribute_id']) || isset($option['name'])) {
                $optionName = strtolower($option['name'] ?? $option['attribute_id'] ?? '');
                if (isset($themeMap[$optionName])) {
                    $themes[] = $themeMap[$optionName];
                }
            }
        }
        
        // Return the first matching theme or a combined theme
        return !empty($themes) ? implode('-', $themes) : null;
    }
    
    /**
     * Bulk Processing Methods
     */
    
    /**
     * Process multiple products in bulk
     *
     * @param array $products - Array of product objects
     * @param array $schema - Amazon schema
     * @param string $schemaV1 - Schema URL
     * @param array $options - Processing options
     * @return array
     */
    public function bulkMapToAmazonSchema($products, $schema, $schemaV1, $options = [])
    {
        $results = [];
        $errors = [];
        $processed = 0;
        $batchSize = $options['batch_size'] ?? 100;
        $includeValidation = $options['include_validation'] ?? false;
        
        // Process in batches to avoid memory issues
        foreach (array_chunk($products, $batchSize) as $batchIndex => $batch) {
            foreach ($batch as $product) {
                try {
                    $productId = $product->id ?? $processed;
                    
                    if ($includeValidation) {
                        $result = $this->mapToAmazonSchemaWithValidation($product, $schema, $schemaV1);
                        $results[$productId] = $result;
                    } else {
                        $result = $this->mapToAmazonSchema($product, $schema, $schemaV1);
                        $results[$productId] = ['data' => $result];
                    }
                    
                    $processed++;
                    
                    // Progress callback if provided
                    if (isset($options['progress_callback']) && is_callable($options['progress_callback'])) {
                        $options['progress_callback']($processed, count($products));
                    }
                    
                } catch (\Exception $e) {
                    $errors[$product->id ?? $processed] = $e->getMessage();
                    $processed++;
                }
            }
            
            // Memory cleanup between batches
            if ($batchIndex % 10 === 0) {
                gc_collect_cycles();
            }
        }
        
        return [
            'results' => $results,
            'errors' => $errors,
            'processed' => $processed,
            'total' => count($products)
        ];
    }
    
    /**
     * Generate Amazon feed XML for bulk upload
     *
     * @param array $mappedProducts - Array of mapped product data
     * @param array $options - Feed options
     * @return string XML content
     */
    public function generateAmazonFeedXml($mappedProducts, $options = [])
    {
        $merchantId = $options['merchant_id'] ?? 'YOUR_MERCHANT_ID';
        $feedType = $options['feed_type'] ?? 'Product';
        $messageType = $options['message_type'] ?? 'Product';
        
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><AmazonEnvelope></AmazonEnvelope>');
        
        // Add header
        $header = $xml->addChild('Header');
        $header->addChild('DocumentVersion', '1.01');
        $header->addChild('MerchantIdentifier', $merchantId);
        
        // Add message type
        $xml->addChild('MessageType', $messageType);
        
        // Add products
        foreach ($mappedProducts as $index => $productData) {
            $message = $xml->addChild('Message');
            $message->addChild('MessageID', $index + 1);
            
            $product = $message->addChild('Product');
            
            foreach ($productData as $field => $value) {
                if (is_array($value)) {
                    $this->addArrayToXml($product, $field, $value);
                } else {
                    $product->addChild($field, htmlspecialchars((string)$value));
                }
            }
        }
        
        return $xml->asXML();
    }
    
    private function addArrayToXml($parent, $name, $array)
    {
        if (isset($array['Amount']) && isset($array['CurrencyCode'])) {
            // Price structure
            $price = $parent->addChild($name);
            $price->addChild('Amount', $array['Amount']);
            $price->addChild('CurrencyCode', $array['CurrencyCode']);
        } elseif (isset($array['value']) && isset($array['unit'])) {
            // Dimension structure
            $dimension = $parent->addChild($name);
            $dimension->addChild('value', $array['value']);
            $dimension->addChild('unit', $array['unit']);
        } elseif (isset($array['link'])) {
            // Image locator structure
            $locator = $parent->addChild($name);
            $link = $locator->addChild('link');
            $link->addChild('resource', htmlspecialchars($array['link']['resource']));
            $link->addChild('verb', $array['link']['verb']);
        } else {
            // Generic array handling
            foreach ($array as $key => $value) {
                if (is_array($value)) {
                    $this->addArrayToXml($parent, $key, $value);
                } else {
                    $parent->addChild($key, htmlspecialchars((string)$value));
                }
            }
        }
    }
    
    /**
     * Safely extract scalar value from product, handling relationships
     *
     * @param object $product
     * @param string $field
     * @param string|null $relationField
     * @return mixed|null
     */
    private function getProductScalarValue($product, $field, $relationField = null)
    {
        if (!is_object($product)) {
            return is_array($product) ? ($product[$field] ?? null) : null;
        }
        
        $value = $product->$field ?? null;
        
        // If it's a relationship and we want a specific field from it
        if ($relationField && $value instanceof \Illuminate\Database\Eloquent\Model) {
            return $value->$relationField ?? null;
        }
        
        // If it's an Eloquent object, don't return it
        if ($value && (
            $value instanceof \Illuminate\Database\Eloquent\Model ||
            $value instanceof \Illuminate\Database\Eloquent\Collection ||
            $value instanceof \Illuminate\Support\Collection
        )) {
            return null;
        }
        
        return $value;
    }
    
    /**
     * Get value from product object
     *
     * @param object $product
     * @param string $field
     * @return mixed|null
     */
    private function getProductValue($product, $field)
    {
        if (is_array($product)) {
            return $product[$field] ?? null;
        }
        
        if (is_object($product)) {
            return $product->$field ?? null;
        }
        
        return null;
    }
    
    /**
     * Check if product has a value for given field
     *
     * @param object $product
     * @param string $field
     * @return bool
     */
    private function hasProductValue($product, $field)
    {
        if (is_array($product)) {
            return isset($product[$field]);
        }
        
        if (is_object($product)) {
            return isset($product->$field);
        }
        
        return false;
    }
    
    /**
     * Helper methods for complex field extractions
     */
    
    private function getBrandName($product)
    {
        $brandId = $this->getProductValue($product, 'brand_id');
        // You'll need to implement brand lookup based on brand_id
        // For now, extract from product name or description
        $name = $this->getProductValue($product, 'name');
        if (strpos($name, '5 Core') !== false) {
            return '5 Core';
        }
        return '5 Core';
    }
    
    private function getCleanDescription($product)
    {
        $description = $this->getProductValue($product, 'description');
        if (!$description) return null;
        
        // Remove HTML tags and clean up
        $clean = strip_tags($description);
        
        // Remove extra whitespace, newlines, and normalize spaces
        $clean = preg_replace('/\s+/', ' ', $clean);
        
        // Remove unicode characters like \u{A0} (non-breaking space)
        $clean = preg_replace('/\p{C}+/u', ' ', $clean);
        
        // Trim and limit length for Amazon (typically 2000 chars max)
        $clean = trim($clean);
        if (strlen($clean) > 2000) {
            $clean = substr($clean, 0, 1997) . '...';
        }
        
        return $clean;
    }
    
    private function extractBulletPoints($product)
    {
        $description = $this->getProductValue($product, 'description');
        if (!$description) return null;
        
        // Extract bullet points from description
        $bullets = [];
        
        // Look for 【】 style bullets
        if (preg_match_all('/【([^】]+)】([^【]*)/u', $description, $matches)) {
            for ($i = 0; $i < min(5, count($matches[0])); $i++) {
                $title = trim($matches[1][$i]);
                $content = trim(strip_tags($matches[2][$i]));
                $bullets[] = $title . ': ' . $content;
            }
        }
        
        return !empty($bullets) ? $bullets : null;
    }
    
    private function extractMaterialFromDescription($product)
    {
        $description = $this->getProductValue($product, 'description');
        if (!$description) {
            return $this->getProductValue($product, 'material');
        }
        
        // Look for material mentions
        if (preg_match('/Material\s*:\s*([^<\n]+)/i', $description, $matches)) {
            return trim($matches[1]);
        }
        
        // Look for common materials in text
        $materials = ['Metal and Wood', 'Wood', 'Metal', 'Plastic', 'Steel', 'Aluminum'];
        foreach ($materials as $material) {
            if (stripos($description, $material) !== false) {
                return $material;
            }
        }
        
        return null;
    }
    
    private function extractShapeFromDescription($product)
    {
        $description = $this->getProductValue($product, 'description');
        if (!$description) return null;
        
        // Look for shape mentions
        if (preg_match('/Shape\s*:\s*([^<\n]+)/i', $description, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }
    
    private function extractQuantityFromDescription($product)
    {
        $name = $this->getProductValue($product, 'name');
        
        // Look for pack quantities like "2Pack", "2-Pack", etc.
        if (preg_match('/(\d+)[\s-]*pack/i', $name, $matches)) {
            return (int)$matches[1];
        }
        
        return 1; // Default to 1
    }
    
    private function extractPackageQuantity($product)
    {
        $description = $this->getProductValue($product, 'description');
        
        // Look for "Package Include:" section
        if (preg_match('/Package Include[^:]*:\s*(\d+)x/i', $description, $matches)) {
            return (int)$matches[1];
        }
        
        return $this->extractQuantityFromDescription($product);
    }
    
    private function getThumbnailUrl($product)
    {
        // Check if thumbnail relation is loaded
        if (isset($product->thumbnail) && $product->thumbnail) {
            return $product->thumbnail->external_link;
        }
        
        // Fallback to thumbnail_img field if available
        $thumbnailId = $this->getProductValue($product, 'thumbnail_img');
        if ($thumbnailId) {
            // You'll need to implement upload lookup
            // For now return a placeholder
            return null;
        }
        
        return null;
    }

   
}