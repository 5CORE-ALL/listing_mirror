<?php

namespace App\Services\Shopify;

class AmazonToShopifyMapper
{
    public static function mapProduct(array $amazonData): array
    {
        // === Safe field extraction ===
        $getFirstValue = fn($key) => $amazonData[$key][0]['value'] ?? null;
        $getFirstArray = fn($key) => $amazonData[$key] ?? [];

        // === Core Fields ===
        $title = $getFirstValue('item_name') ?: 'Unnamed Product';
        $description = $getFirstValue('product_description') ?: 'No description available.';
        $vendor = $getFirstValue('brand') ?: 'Unknown Brand';

        // Map Amazon item_type_keyword to Shopify product_type
        $productType = self::mapProductType($getFirstValue('item_type_keyword')) ?: 'Uncategorized';

        // === Pricing ===
        $price = $amazonData['purchasable_offer'][0]['our_price'][0]['schedule'][0]['value_with_tax'] ?? '50.00';
        $listPrice = $getFirstValue('list_price');

        // === Identifiers ===
        $upc = null;
        foreach ($getFirstArray('externally_assigned_product_identifier') as $id) {
            if (($id['type'] ?? '') === 'upc') {
                $upc = $id['value'];
                break;
            }
        }
        $sku = $getFirstValue('model_number') ?: $getFirstValue('part_number') ?: 'SKU-' . uniqid();

        // === Weight ===
        $itemWeight = self::extractWeight($amazonData);
        $grams = round($itemWeight['value'] * 1000); // Convert kg to grams

        // === Images ===
        $images = self::extractImages($amazonData);

        // === Description with Bullet Points ===
        $bulletHtml = '';
        if (!empty($amazonData['bullet_point'])) {
            $bullets = array_map(fn($bp) => '<li>' . htmlspecialchars($bp['value']) . '</li>', $amazonData['bullet_point']);
            $bulletHtml = '<ul>' . implode('', $bullets) . '</ul>';
        }
        $bodyHtml = '<p>' . nl2br(htmlspecialchars($description)) . '</p>' . $bulletHtml;

        // === Variant (Single by default) ===
        $variant = [
            'option1' => 'Default Title',
            'price' => $price,
            'compare_at_price' => $listPrice ?: null,
            'sku' => $sku,
            'barcode' => $upc,
            'grams' => $grams,
            'weight' => $itemWeight['value'],
            'weight_unit' => $itemWeight['unit'],
            'inventory_quantity' => $amazonData['fulfillment_availability'][0]['quantity'] ?? 100,
            'inventory_management' => 'shopify',
            'inventory_policy' => 'deny',
            'fulfillment_service' => 'manual',
            'requires_shipping' => true,
            'taxable' => true,
        ];

        // === Tags ===
        $tags = array_filter([
            $getFirstValue('style'),
            $getFirstValue('material'),
            $getFirstValue('base_type'),
            $getFirstValue('color') ? 'Color: ' . $getFirstValue('color') : null,
            'Amazon Import',
            'Auto Mapped'
        ]);

        // === Metafields (Store all other attributes) ===
        $metafields = self::extractMetafields($amazonData);

        // === Final Payload ===
        return [
            'title' => $title,
            'body_html' => $bodyHtml,
            'vendor' => $vendor,
            'product_type' => $productType,
            'status' => 'active',
            'variants' => [$variant],
            'images' => $images,
            'tags' => implode(', ', $tags),
            'metafields' => $metafields,
        ];
    }

    private static function extractWeight(array $amazonData): array
    {
        // Try item_weight first
        if (!empty($amazonData['item_weight'][0])) {
            $unit = $amazonData['item_weight'][0]['unit'] ?? 'kg';
            $value = (float)$amazonData['item_weight'][0]['value'];

            if ($unit === 'pounds') {
                $value = $value * 0.453592; // Convert lbs to kg
            }

            return ['value' => $value, 'unit' => 'kg'];
        }

        // Fallback to item_package_weight
        if (!empty($amazonData['item_package_weight'][0])) {
            $unit = $amazonData['item_package_weight'][0]['unit'] ?? 'kg';
            $value = (float)$amazonData['item_package_weight'][0]['value'];

            if ($unit === 'pounds') {
                $value = $value * 0.453592;
            }

            return ['value' => $value, 'unit' => 'kg'];
        }

        return ['value' => 1.2, 'unit' => 'kg']; // Default
    }

    private static function extractImages(array $amazonData): array
    {
        $imageKeys = [
            'main_product_image_locator',
            'other_product_image_locator_1',
            'other_product_image_locator_2',
            'other_product_image_locator_3',
            'other_product_image_locator_4',
            'other_product_image_locator_5',
            'other_product_image_locator_6',
            'other_product_image_locator_7',
            'other_product_image_locator_8',
        ];

        $images = [];
        foreach ($imageKeys as $key) {
            $url = $amazonData[$key][0]['media_location'] ?? null;
            if ($url) {
                $images[] = [
                    'src' => $url,
                    'alt' => 'Product Image'
                ];
            }
        }
        return $images;
    }

    private static function mapProductType(?string $amazonType): ?string
    {
        if (!$amazonType) return null;

        // Extract top-level category from Amazon's hierarchical path
        $parts = explode(' > ', $amazonType);
        return $parts[0] ?? 'Uncategorized';
    }

    private static function extractMetafields(array $amazonData): array
    {
        $metafields = [];

        // Define which fields to map to metafields
        $fieldMappings = [
            'manufacturer' => ['namespace' => 'amazon', 'type' => 'single_line_text_field'],
            'model_number' => ['namespace' => 'amazon', 'type' => 'single_line_text_field'],
            'part_number' => ['namespace' => 'amazon', 'type' => 'single_line_text_field'],
            'style' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'material' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'base_type' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'color' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'load_capacity' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'warranty_description' => ['namespace' => 'specs', 'type' => 'multi_line_text_field'],
            'country_of_origin' => ['namespace' => 'specs', 'type' => 'single_line_text_field'],
            'item_length_width_height' => ['namespace' => 'specs', 'type' => 'json_string'],
            'item_package_dimensions' => ['namespace' => 'specs', 'type' => 'json_string'],
            'item_package_weight' => ['namespace' => 'specs', 'type' => 'json_string'],
            'number_of_items' => ['namespace' => 'specs', 'type' => 'number_integer'],
            'batteries_required' => ['namespace' => 'specs', 'type' => 'boolean'],
            'supplier_declared_dg_hz_regulation' => ['namespace' => 'compliance', 'type' => 'single_line_text_field'],
            'gpsr_safety_attestation' => ['namespace' => 'compliance', 'type' => 'boolean'],
            'ships_globally' => ['namespace' => 'shipping', 'type' => 'boolean'],
        ];

        foreach ($fieldMappings as $key => $config) {
            if (isset($amazonData[$key]) && !empty($amazonData[$key][0]['value'])) {
                $value = $amazonData[$key][0]['value'];

                // Special handling for complex fields
                if ($key === 'item_length_width_height' || $key === 'item_package_dimensions') {
                    $value = json_encode($amazonData[$key][0]);
                }

                $metafields[] = [
                    'namespace' => $config['namespace'],
                    'key' => $key,
                    'value' => $value,
                    'type' => $config['type']
                ];
            }
        }

        return $metafields;
    }
}