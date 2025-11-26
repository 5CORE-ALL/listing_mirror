<?php 

namespace App\Helpers;

class AmazonProductPayloadHelper
{
    /**
     * Get payload template for a given product type
     */
    public static function getPayloadForType(string $productType, string $marketplaceId): array
    {
        switch (strtoupper($productType)) {
            case 'MICROPHONE_STAND':
                return self::microphoneStandPayload($marketplaceId);
                 case 'SPEAKER_AMPLIFIER_STAND':
                return self::microphoneStandPayload($marketplaceId);

            // Example placeholders (add more schemas here)
            case 'DRUM_STOOL':
                return self::drumStoolPayload($marketplaceId);

            case 'GUITAR_STRING':
                return self::guitarStringPayload($marketplaceId);

            case 'PLECTRUM':
                return self::plectrumPayload($marketplaceId);

            default:
                return [];
        }
    }

    /**
     * MICROPHONE STAND Schema
     */
    private static function microphoneStandPayload(string $marketplaceId): array
    {
        return [
            "item_name" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "microphone stands"
            ]],
            "item_type_keyword" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "3"
            ]],
            "brand" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "5 CORE"
            ]],
            "product_description" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "8"
            ]],
            "bullet_point" =>  [
                ["language_tag" => "en_US","marketplace_id" => $marketplaceId,"value" => "b9"],
                ["language_tag" => "en_US","marketplace_id" => $marketplaceId,"value" => "b10"],
                ["language_tag" => "en_US","marketplace_id" => $marketplaceId,"value" => "b11"],
                ["language_tag" => "en_US","marketplace_id" => $marketplaceId,"value" => "b12"],
                ["language_tag" => "en_US","marketplace_id" => $marketplaceId,"value" => "b13"]
            ],
            "main_product_image_locator" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_1" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_2" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_3" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_4" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_5" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_6" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_7" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "other_product_image_locator_8" =>  [[
                "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
            ]],
            "model_number" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "14"
            ]],
            "part_number" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "17"
            ]],
            "manufacturer" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "15"
            ]],
            "base_type" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "Flat"
            ]],
            "externally_assigned_product_identifier" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "123",
                "type" => "upc"
            ]],
            "style" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "16"
            ]],
            "material" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "Acrylonitrile Butadiene Styrene (ABS)"
            ]],
            "warranty_description" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "26"
            ]],
            "batteries_included" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "false"
            ]],
            "batteries_required" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "false"
            ]],
            "supplier_declared_dg_hz_regulation" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "not_applicable"
            ]],
            "condition_type" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "new_new"
            ]],
            "country_of_origin" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "US"
            ]],
            "fulfillment_availability" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "quantity" => "18",
                "fulfillment_channel_code" => "DEFAULT"
            ]],
            "purchasable_offer" =>  [[
                "currency" => "USD",
                "marketplace_id" => $marketplaceId,
                "our_price" =>  [[
                    "schedule" =>  [[
                        "value_with_tax" => "19"
                    ]]
                ]]
            ]],
            "list_price" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "currency" => "USD",
                "value" => "20"
            ]],
            "item_package_dimensions" =>  [[
                "length" => ["value" => "21","unit" => "centimeters"],
                "width"  => ["value" => "22","unit" => "centimeters"],
                "height" => ["value" => "23","unit" => "centimeters"]
            ]],
            "item_package_weight" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "24",
                "unit" => "hundredths_pounds"
            ]],
            "item_weight" =>  [[
                "language_tag" => "en_US",
                "marketplace_id" => $marketplaceId,
                "value" => "29",
                "unit" => "milligrams"
            ]]
        ];
    }

    /**
     * Placeholder: Drum Stool
     */
    private static function drumStoolPayload(string $marketplaceId): array
    {
        return []; // TODO: define schema
    }

    /**
     * Placeholder: Guitar String
     */
    private static function guitarStringPayload(string $marketplaceId): array
    {
        return []; // TODO: define schema
    }

    /**
     * Placeholder: Plectrum
     */
    private static function plectrumPayload(string $marketplaceId): array
    {
        return []; // TODO: define schema
    }
}
