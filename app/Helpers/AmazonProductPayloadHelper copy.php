<?php 
 
namespace App\Helpers;

class AmazonProductPayloadHelper
{
    public static function getPayloadForType(string $productType, string $marketplaceId): array
    {
        switch ($productType) {
            case 'MICROPHONE_STAND':
                return self::microphoneStandPayload($marketplaceId);
            // Add more product types here
            default:
                return [];
        }
    }

   private static function microphoneStandPayload(string $marketplaceId): array
{
    return [
       "item_name" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "microphone stands"
      ]
       ],
    "item_type_keyword" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "3"
      ]
       ],
    "brand" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "5 CORE"
      ]
       ],
    "product_description" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "8"
      ]
       ],
    "bullet_point" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "b9"
      ]
      , [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "b10"
      ]
      , [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "b11"
      ]
      , [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "b12"
      ]
      , [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "b13"
      ]
      ],
    "main_product_image_locator" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_1" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_2" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_3" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_4" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_5" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_6" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_7" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "other_product_image_locator_8" =>  [
      [
        "media_location" => "https://guitarshopstores.com/public/uploads/all/KXPWVoF0jNtow0XVbPBF49O115m3uHpYCc2VeewU.jpg"
      ]
      ],
    "model_number" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "14"
      ]
       ],
    "part_number" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "17"
      ]
       ],
    "manufacturer" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "15"
      ]
       ],
    "base_type" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "Flat"
      ]
       ],
    "externally_assigned_product_identifier" =>  [
     [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "123",
        "type" => "upc",
      ]
     ],
    "style" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "16"
      ]
       ],
    "material" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "Acrylonitrile Butadiene Styrene (ABS)"
      ]
       ],
    "warranty_description" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "26"
      ]
       ],
    "batteries_included" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "false"
      ]
       ],
    "batteries_required" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "false"
      ]
       ],
    "supplier_declared_dg_hz_regulation" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "not_applicable"
      ]
       ],
    "condition_type" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "new_new"
      ]
       ],
    "country_of_origin" =>  [
       [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "US"
      ]
       ],
    "fulfillment_availability" =>  [
     [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "quantity" => "18",
        "fulfillment_channel_code" => "DEFAULT",
      ]
     ],
    "purchasable_offer" =>  [
      [
        "currency" => "USD",
        "our_price" =>  [
          [
            "schedule" =>  [
              [
                "value_with_tax" => "19"
              ]
            ]
          ]
        ]
      ]
              ],
    "list_price" =>  [
      [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "currency" => "USD",
        "value" => "20",
      ]
      ],
    "item_package_dimensions" =>  [
       [
        "length" =>  [
          "value" => "21",
          "unit" => "centimeters",
        ],
        "width" =>  [
          "value" => "22",
          "unit" => "centimeters",
        ],
        "height" =>  [
          "value" => "23",
          "unit" => "centimeters",
        ]
      ]
        ],
    "item_package_weight" =>  [
    [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "24",
        "unit" => "hundredths_pounds",
      ]
    ],
    "item_weight" =>  [
      [
        "language_tag" => "en_US",
        "marketplace_id" => "ATVPDKIKX0DER",
        "value" => "29",
        "unit" => "milligrams",
      ]
    ]
    ];
}
}
