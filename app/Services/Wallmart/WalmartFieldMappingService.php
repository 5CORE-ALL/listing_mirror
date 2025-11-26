<?php

namespace App\Services\Wallmart;

class WalmartFieldMappingService
{
    protected array $amazonPayload;

    public function __construct(array $amazonPayload)
    {
        $this->amazonPayload = $amazonPayload;
    }

    /**
     * Map Amazon payload to Walmart MPItem structure
     */
    public function map(): array
    {
        $mpItem = [];

        // SKU & Product Identifiers
        $mpItem['Orderable'] = [
            'sku' => $this->amazonPayload['sku'] ?? null,
            'productIdentifiers' => [
                'productIdType' => strtoupper($this->amazonPayload['externally_assigned_product_identifier'][0]['type']) ?? "UPC",
                'productId'     => $this->amazonPayload['externally_assigned_product_identifier'][0]['value'] ?? null,
            ],
            'price' => $this->amazonPayload['list_price'][0]['value'] ?? null,
            'ShippingWeight' => $this->amazonPayload['item_package_weight'][0]['value'] ?? null,
        ];

        // Visible Info
        $categoryName = 'Pro Audio Speaker Stands'; // static for now
        $mpItem['Visible'][$categoryName] = [
            'productName'     => $this->amazonPayload['item_name'][0]['value'] ?? null,
            'shortDescription'=> $this->amazonPayload['product_description'][0]['value'] ?? null,
            'brand'           => $this->amazonPayload['brand'][0]['value'] ?? null,
            'manufacturer'    => $this->amazonPayload['manufacturer'][0]['value'] ?? null,
            'modelNumber'     => $this->amazonPayload['model_number'][0]['value'] ?? null,
            'material'        => isset($this->amazonPayload['material'][0]['value']) ? [$this->amazonPayload['material'][0]['value']] : [],
            'condition'       => $this->amazonPayload['condition_type'][0]['value']=='new_new'?'New':'New',
            'mainImageUrl'    => $this->amazonPayload['main_product_image_locator'][0]['media_location'] ?? null,
            'productSecondaryImageURL' => [],
            'keyFeatures'     => [],
            'isProp65WarningRequired' => $this->amazonPayload['prop65_warning'][0]['value'] ?? 'No',
            'assembledProductLength'   => $this->amazonPayload['item_dimensions'][0]['length']['value'] ?? null,
            'assembledProductHeight'   => $this->amazonPayload['item_dimensions'][0]['height']['value'] ?? null,
            'assembledProductWidth'    => $this->amazonPayload['item_dimensions'][0]['width']['value'] ?? null,
            'assembledProductWeight'   => $this->amazonPayload['item_package_weight'][0]['value'] ?? null,
            'color'                    => $this->amazonPayload['color'][0]['value'] ?? null,
            'countPerPack'             => $this->amazonPayload['unit_count'][0]['value'] ?? null,
            'has_written_warranty'     => $this->amazonPayload['warranty_description'][0]['value'] ?? 'No',
        ];

        // Map bullet points
        if (!empty($this->amazonPayload['bullet_point'])) {
            foreach ($this->amazonPayload['bullet_point'] as $bullet) {
                $mpItem['Visible'][$categoryName]['keyFeatures'][] = $bullet['value'] ?? null;
            }
        }

        // Map secondary images
        for ($i = 1; $i <= 10; $i++) {
            $key = 'other_product_image_locator_' . $i;
            if (!empty($this->amazonPayload[$key][0]['media_location'])) {
                $mpItem['Visible'][$categoryName]['productSecondaryImageURL'][] = $this->amazonPayload[$key][0]['media_location'];
            }
        }

        return [
            'MPItemFeedHeader' => [
                'businessUnit' => 'WALMART_US',
                'locale'       => 'en',
                'version'      => '5.0.20250121-19_24_23-api'
            ],
            'MPItem' => [$mpItem]
        ];
    }
}