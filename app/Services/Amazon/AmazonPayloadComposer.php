<?php 
namespace App\Services\Amazon;

use App\Models\Product;

class AmazonPayloadComposer
{
    public function compose(Product $product): array
    {
        return [
            'sku' => $product->sku,
            'item_name' => $product->title,
            'brand' => $product->brand,
            'product_description' => $product->description,
            'external_product_id' => $product->upc,
            'external_product_id_type' => 'UPC',
            'item_type_keyword' => $product->category_slug,
            'color' => $product->color,
            'material' => $product->material,
            'included_components' => $product->included_components,
            'country_of_origin' => $product->origin_country,
            'bullet_point' => explode('|', $product->features), // pipe-separated in DB
            'generic_keywords' => explode(',', $product->tags), // comma-separated
            'is_customizable' => $product->is_customizable,
            'product_type' => $product->amazon_product_type ?? 'UNKNOWN',
            'status' => 'draft',
            'source' => 'internal_db'
        ];
    }
}