<?php

namespace App\Http\Controllers;

use Log;
use Auth;
use Image;
use Storage;
use Response;
use Carbon\Carbon;
use App\Models\Upload;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use CoreComponentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use JsonSchema\Constraints\Factory;
use Illuminate\Support\Facades\Http;
use JsonSchema\Constraints\Constraint;
use App\Http\Resources\V2\UploadedFileCollection;

use App\Models\MarketplaceListingStatus;
use App\Services\Amazon\AmazonProductService;
use App\Helpers\AmazonProductPayloadHelper;
use App\Http\Controllers\AizUploadController;
use App\Services\Ebay\InventoryItemService;
use App\Services\Ebay\OfferService;
use App\Services\Shopify\ShopifyService;
use App\Services\Shopify\AmazonToShopifyMapper;


/*** Controller for managing Ebay listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Ebay's Selling Partner API for product listings.
 ***/

class ShopifyListingProductController extends Controller
{
   
    public function storeProduct(ShopifyService $shopify)
{
    try {
        // === Parse Amazon JSON ===
       $json = '{
    "item_name": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 Core Microphone Stand Pair Adjustable 31 to 54 PA DJ Tripod Stands Mount Heavy Duty w 35mm Insert 132 Lbs Capacity - SPKR STAND TEST LIST MIR"
        }
    ],
    "item_type_keyword": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "MICROPHONE_STAND"
        }
    ],
    "brand": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 CORE"
        }
    ],
    "externally_assigned_product_identifier": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "810199691480",
            "type": "upc"
        }
    ],
    "product_description": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Elevate your sound with this heavy-duty speaker stand, designed for durability, stability, and universal compatibility. With an adjustable height range of 31 to 54 inches, it’s perfect for DJs, live events, studios, and more. Built from rugged steel, it supports up to 132 lbs and fits all standard 35mm speaker mounts. The tripod base offers excellent balance, while the lightweight, foldable design ensures easy transport and setup. This universal speaker tripod stand delivers reliable performance wherever you go. A must-have for audio professionals and enthusiasts alike."
        }
    ],
    "bullet_point": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Adjustable Height Speaker Stand 】 Extends from 31 to 54 inches, place your speaker at perfect height, ideal for DJs, live sound, on Stage or studio use"
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Heavy Duty Tripod Support】 – Strong steel build holds up to 132 lbs. Sturdy speaker stands for large speakers, studio monitors, PA System etc."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Universal 35mm Speaker Pole】 – Compatible with all standard 35mm mounts. Works with most speakers in the market."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Secure Locking System】- Equipped with a sturdy locking pin and tension knob, the stand securely holds your speaker at the set height, preventing slips or sudden drops during use."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Stable Tripod Base Design】 – 380mm wide legs and sturdy 35mm\/38mm tubing offer excellent balance for any type of floor or stage."
        }
    ],
    "main_product_image_locator": [
        {
            "media_location": "https://uce376bce752decec4fd3cccd003.previews.dropboxusercontent.com/p/thumb/ACxMKOKpcX_pfkdLlJLBcTMqK1uNW_yQe9zmuU4PfYRwvphypjeYBGShyNENuHiwHEUZ_Bg78PDwgJ9jwvmaJgKFpGNPohd6PfQJhGW7YUqdoxntu1QebJ6ATJPxPj_twUcMhy4GqcKhgFoHDzv8GUjJPr2cOf1XF8L9x6vJaPfqsGo0hpymPVW_Dlm8e8dLuHEn3JD2oWtMxJAwn_aUqzJY_9am6I2eel33Oew95CXTqyQPuP9nNrAQpd3cIgFbghUCJlsmk8tceiVCe1xQZQ3Y7BIPMCC-LSYdHFaFvn4s3Hq0IOqvCuLNChXC7G066_oqvekiadKbEaalgnmI9pcQFiJz2Re64OJKTBonYvUCMA/p.jpeg"
        }
    ],
    "other_product_image_locator_1": [
        {
            "media_location": "https://uc6c5f0f1fbfb80975b1caca04b1.previews.dropboxusercontent.com/p/thumb/ACxWQDRhO5hBxyJtLqzS7YJoxQU2Yv9O0UtXLMuGdL_vGYyW_3bthz2vTXEIkdFtQRFlTjHumztehlhgV4SdlsQEJGQHEna1gG93X2PQ5a_MAkDR9ykAsQOXOZwy-Cohb5BMYQmQIkwRXCYnAGi8puklnW3fLgVluSyndYeEhmHdZJSuV_UWXr9w-Qo8CSwvf-hSrb6HrA-CNZzr8Ao9Rw22tflG1zJlYFeV-5VJAL0xE7A2HQyWF0DENdzjKKxGlUu4zOBv-yz7CQkR17XFSiTI-mAkSedol15iY2rOCrEXwLJf6uAR9tL_oHt8mwCtF88VLQwZDpl6rUvmeKP-A3YM_IlWaZNEC3b-DMwg2EMTfQ/p.jpeg"
        }
    ],
    "other_product_image_locator_2": [
        {
            "media_location": "https://ucbdf7dbfcba5dba65630df3a2a5.previews.dropboxusercontent.com/p/thumb/ACyAtyd_R9r5oVkfdauyaX3UvoXennbqJnIYR8BJNBoelHEpYUNRHogwXw7LNfyiGjU3cJ-gjVVGkOEC_IxqXdV-qj_AmqT2paXQ0gp5VE4eL6USO2A9KSlzfOjdp3dIpK4SUC-f-PoUqdshN2oWlVTK96k9EplJCGYCgEnmKa2FrVjGzaokAGS2prfbA6h-Gey_AlHCY2iwNhRHpQR7gQ0ocP5nuhZu4cR8eof26lII0IXK2iKIoSvl-LZ1j4uRp5BvDqwW1WFfLP0YggoefOOR3D2ZYqTgv38omw3U0rC0QTqhMwBNLmX-UWnV4oGHoSZgH-Gsylf61Bl0g7AoxAc6dMZE_ybX7-Se032VvkOOfA/p.jpeg"
        }
    ],
    "other_product_image_locator_3": [
        {
            "media_location": "https://ucc2fbe67ce0930dbe08887a890b.previews.dropboxusercontent.com/p/thumb/ACzZizv4ARRJZTJeq6AhntSBk2a9rnz-EoKDDZBhJzBZQCjT7f7MLbCilgv108uwHHi96FQ3pH7eM5VM70qaHOu5e7cPK942x5EbYk73CdChZ8WUpwA9p9pqlLLaLrunK_OZEi9nLjvZT-ouuRE89Pv5D3aQsAUmcuE1UR7o-6mQZLBU_mIQP0de6R5AfvUHuTxAi_seEI5iXDTu-QoudvbcDWld950ak1cyZeKsbt3EkEsLlaD3Mj4L7cS2o1YiMCERkVtUbYCaF_9Blj7JKOwuAwGBNiT9S-viu0qoJxnbZHACXgW4_WQ7HRSkmYKYT0_-AF4MP2tz_scSyD8JulqmBVqy8SZhek3zEaAmSb29PQ/p.jpeg"
        }
    ],
    "other_product_image_locator_4": [
        {
            "media_location": "https://uc13e75f3d79a6f2d3fd52316c91.previews.dropboxusercontent.com/p/thumb/ACwH2GIpJ_1GIneduh_B8VkNExo_DG43mY7wZvXJebIE0I1-hygZUuc27dQkC5DT1Bbuh3P1p_7fE86reoG3xaNa37aOh2-WPyND2Hz3W8XxJIVqFpwsjEzlfpLFkDkE_BzbIO9ECH8Jr7U92BqTPWig5PyuNPHRv7vNjwwhUi5RT1JpVtiv6jk9gFEV2yipd6s2havYYLHOj3sP9jVbuC4hVTcg6qdVPEC2NCM1DEFrMLgeJicByLSM_fbfa5YYi_y4tSiW0p-BdNEFmvKm-99ZF74UZ9bhUv1qlSCWZgRups-XwRRHJL6DkBNYcwQbzZtj410gfRcPezdzc1G65B4litstxJRPu9RSq4JRgz2Z_A/p.jpeg"
        }
    ],
    "other_product_image_locator_5": [
        {
            "media_location": "https://ucfae592181f45569334ca263576.previews.dropboxusercontent.com/p/thumb/ACyg8wIbjcEYbxyiUDs2Al57NwudOLOjmI7nYm2oa1UVBZoTqtuaGoBTRdk4Pc_kLck-jYQlzgZdS5_dxOjUPx3iNLfLr3eq9zKIXQmZhkfvRp1agwiNhTIe12KA8kvUEEH5RY5eMspNnosVzIV3BwPbSEVTiyWgSGLPyeHu-yTRWlkV9IK4RWyn4h3KVFG3Oe2vBeqmGwq9jUGfo8A8pBBq7qInDP1QGCDhObBhLQvWBNWVBXbTUefX2k-Zanfojmy18z8z3i5Hvs_4GYmMWeaBYwzoBGdCjbN45iRURPS4Fd745OmkzNqLe-WeMFV804pV5VW_q3rHkT49iSPc__c6eIJkGTWvoYqylZyE_vnjgg/p.jpeg"
        }
    ],
    "other_product_image_locator_6": [
        {
            "media_location": "https://uc4dc27f9af26f5abe5711127bc6.previews.dropboxusercontent.com/p/thumb/ACxOmUMaos7Yen1SK77QCw1wy318ywH8YGBoiWEXJ-zltWDPCjKw36RhBS4DLJb0Ud8oXuLf9_x4SY8eDxeYRyr8mzpJnl3o8SZJw_YXJRDxoOSZM7A_2EwE9MPtG01ra0czFeisrYgpTtAzxJF5JdeHt4ZJpdGIpg-eGA2mN_-y3m7Ss2d5tf2CHwsfWogOrtK9_8Xbbjp2sAyW2Dnw2J1K-NZZHQeY7kGGt-v7ywZ3Lt-tKNrFq7Ni5OzRTG1J85jjs0zNNWECJKKTt2x9bLpBowgD7PXX53t1b2eukN81qPpP2y1iq8ee_l1CUahrsdkO2lz6EKPVMPFMEjDHkebCtRUuURCs056kcfldgi4Cbw/p.jpeg"
        }
    ],
    "other_product_image_locator_7": [
        {
            "media_location": "https://ucb7764344ffa302619a0f79f37c.previews.dropboxusercontent.com/p/thumb/ACx_26HZ5VoTI8TGbYhR2uFSFMDb7DjQP6VJWxYEiMKDYkbpQv7JD-VbQS1o9H7EaEGaW-iFSvYWqV5Ua6p5mDlm-kUHgkQbYW3V_tovwABweYO-hvij6ycH2qL_dFupCeEttkp7QOW4HVT5-8qcYk4npz2P0xkWzGOD1XmF_AqtrL9njjJHIG4ELuUkzaeBAsVzUtamnLkMSWKvswwQu6eQ46InNRD2c8LwQu4Bm8ZAPAao3ypQcIxlsbTnPjLD1o5fnJ7Jxo-ef9M6eKqA3_AsIsxYA_v8BjFtnzofyIr_ytqIDw_i--24ySAitdicZMHjjIq14CcLBpumr84DAVGglQecWhOvDe0JOZ_jrnAp1Q/p.jpeg"
        }
    ],
    "other_product_image_locator_8": [
        {
            "media_location": "https://uc542619256cf0e40077ede6e218.previews.dropboxusercontent.com/p/thumb/ACyBrqPHQIFNXZ6AcwJse52YgzpSjFlLVcXHkm4F7-ADUvVae-miYPJL2lGZ4XeTceHuRAdmLfOk5WPkpwH7xyYI8G6WYQqe6kxIqXDesP1yA5adie25-8jBvjUh3tCS2DpkrKDcYY_7MhOBq68s0Teejd_U8Pj1a3jEWwFYiEo_olUELNRXiPgSz8l2GG7eKROfnuZDJ-5g6RnkApnB7CApJZ74j2OGm15SCjN-Ou0b_bDWqaVC4joGC_JWJ4QIKGTxwEwXqg0BPMK7LGtTaHfS-Tf5DFK2N7hHgJIy6kJUtlvtN15NRJ2WQZYLz5Cv98XLe4uhRO6nS_gW9g3X-pHt-HgJi9hmSArrdJacEHVx9A/p.jpeg"
        }
    ],
    "model_number": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "SPKR STAND TEST LIST MIR-MN001"
        }
    ],
    "manufacturer": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 CORE"
        }
    ],
    "style": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Adjustable Boom Stand"
        }
    ],
    "material": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Metal"
        }
    ],
    "part_number": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "SPKR STAND TEST LIST MIR-PN001"
        }
    ],
    "base_type": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Tripod"
        }
    ],
    "batteries_included": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "false"
        }
    ],
    "fulfillment_availability": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "quantity": "100",
            "fulfillment_channel_code": "DEFAULT"
        }
    ],
    "purchasable_offer": [
        {
            "currency": "USD",
            "marketplace_id": "ATVPDKIKX0DER",
            "our_price": [
                {
                    "schedule": [
                        {
                            "value_with_tax": "50"
                        }
                    ]
                }
            ]
        }
    ],
    "condition_type": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "new_new"
        }
    ],
    "list_price": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "currency": "USD",
            "value": "60"
        }
    ],
    "item_package_dimensions": [
        {
            "length": {
                "value": "21",
                "unit": "inches"
            },
            "width": {
                "value": "22",
                "unit": "inches"
            },
            "height": {
                "value": "23",
                "unit": "inches"
            }
        }
    ],
    "item_package_weight": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1.8",
            "unit": "kilograms"
        }
    ],
    "country_of_origin": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "US"
        }
    ],
    "warranty_description": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1-year limited warranty against manufacturing defects"
        }
    ],
    "batteries_required": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "false"
        }
    ],
    "supplier_declared_dg_hz_regulation": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "not_applicable"
        }
    ],
    "item_weight": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1.2",
            "unit": "kilograms"
        }
    ]
}'; 
        $amazonData = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON: ' . json_last_error_msg());
        }

        // === Map to Shopify format dynamically ===
        $productData = AmazonToShopifyMapper::mapProduct($amazonData);

        // === Create product ===
        $result = $shopify->createProduct($productData);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $result
        ]);

    } catch (\Exception $e) {
        \Log::error('Amazon to Shopify Import Failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}


public function listOnShopify()
{
    $sessionData = session('listOnChannel_Shopify');
    $masterPayLoad = $sessionData['payload'] ?? null;
    $sku = $sessionData['sku'] ?? null;

    $response = $this->processSubmit($masterPayLoad, $sku);
    // dd($response);
    // Decode JSON response
    $responseData = json_decode($response->getContent(), true);

    if (!empty($responseData['success']) && $responseData['success'] === true) {
        // CREATE A ENTRY FOR SHOPIFY LISTING STATUS  
        MarketplaceListingStatus::create([
            'marketplace'   => 'Shopify',
            'sku'           => $sku,
            'status'        => 'Submitted',
            'submissionId'  => $responseData['data']['result']['product']['id'] ?? null,
            'issues'        => null,
            'payload_data'  => json_encode($responseData['productData'] ?? [], JSON_UNESCAPED_UNICODE)
        ]);
    }
}

public function processSubmit($json,$sku)
{    
    try {      
        $amazonData = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON: ' . json_last_error_msg());
        }
        $amazonData['sku']=$sku;        
        $productData = AmazonToShopifyMapper::mapProduct($amazonData);            
        $result = (new ShopifyService())->createProduct($productData);
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $result,
            'productData'=>$productData
        ]);
    } catch (\Exception $e) {
        \Log::error('Amazon to Shopify Import Failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}



public function storeProduct2(ShopifyService $shopify)
{
    // === Parse Amazon JSON ===
    $json = '{
    "item_name": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 Core Microphone Stand Pair Adjustable 31 to 54 PA DJ Tripod Stands Mount Heavy Duty w 35mm Insert 132 Lbs Capacity - SPKR STAND TEST LIST MIR"
        }
    ],
    "item_type_keyword": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "MICROPHONE_STAND"
        }
    ],
    "brand": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 CORE"
        }
    ],
    "externally_assigned_product_identifier": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "810199691480",
            "type": "upc"
        }
    ],
    "product_description": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Elevate your sound with this heavy-duty speaker stand, designed for durability, stability, and universal compatibility. With an adjustable height range of 31 to 54 inches, it’s perfect for DJs, live events, studios, and more. Built from rugged steel, it supports up to 132 lbs and fits all standard 35mm speaker mounts. The tripod base offers excellent balance, while the lightweight, foldable design ensures easy transport and setup. This universal speaker tripod stand delivers reliable performance wherever you go. A must-have for audio professionals and enthusiasts alike."
        }
    ],
    "bullet_point": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Adjustable Height Speaker Stand 】 Extends from 31 to 54 inches, place your speaker at perfect height, ideal for DJs, live sound, on Stage or studio use"
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Heavy Duty Tripod Support】 – Strong steel build holds up to 132 lbs. Sturdy speaker stands for large speakers, studio monitors, PA System etc."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Universal 35mm Speaker Pole】 – Compatible with all standard 35mm mounts. Works with most speakers in the market."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Secure Locking System】- Equipped with a sturdy locking pin and tension knob, the stand securely holds your speaker at the set height, preventing slips or sudden drops during use."
        },
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "【Stable Tripod Base Design】 – 380mm wide legs and sturdy 35mm\/38mm tubing offer excellent balance for any type of floor or stage."
        }
    ],
    "main_product_image_locator": [
        {
            "media_location": "https://uce376bce752decec4fd3cccd003.previews.dropboxusercontent.com/p/thumb/ACxMKOKpcX_pfkdLlJLBcTMqK1uNW_yQe9zmuU4PfYRwvphypjeYBGShyNENuHiwHEUZ_Bg78PDwgJ9jwvmaJgKFpGNPohd6PfQJhGW7YUqdoxntu1QebJ6ATJPxPj_twUcMhy4GqcKhgFoHDzv8GUjJPr2cOf1XF8L9x6vJaPfqsGo0hpymPVW_Dlm8e8dLuHEn3JD2oWtMxJAwn_aUqzJY_9am6I2eel33Oew95CXTqyQPuP9nNrAQpd3cIgFbghUCJlsmk8tceiVCe1xQZQ3Y7BIPMCC-LSYdHFaFvn4s3Hq0IOqvCuLNChXC7G066_oqvekiadKbEaalgnmI9pcQFiJz2Re64OJKTBonYvUCMA/p.jpeg"
        }
    ],
    "other_product_image_locator_1": [
        {
            "media_location": "https://uc6c5f0f1fbfb80975b1caca04b1.previews.dropboxusercontent.com/p/thumb/ACxWQDRhO5hBxyJtLqzS7YJoxQU2Yv9O0UtXLMuGdL_vGYyW_3bthz2vTXEIkdFtQRFlTjHumztehlhgV4SdlsQEJGQHEna1gG93X2PQ5a_MAkDR9ykAsQOXOZwy-Cohb5BMYQmQIkwRXCYnAGi8puklnW3fLgVluSyndYeEhmHdZJSuV_UWXr9w-Qo8CSwvf-hSrb6HrA-CNZzr8Ao9Rw22tflG1zJlYFeV-5VJAL0xE7A2HQyWF0DENdzjKKxGlUu4zOBv-yz7CQkR17XFSiTI-mAkSedol15iY2rOCrEXwLJf6uAR9tL_oHt8mwCtF88VLQwZDpl6rUvmeKP-A3YM_IlWaZNEC3b-DMwg2EMTfQ/p.jpeg"
        }
    ],
    "other_product_image_locator_2": [
        {
            "media_location": "https://ucbdf7dbfcba5dba65630df3a2a5.previews.dropboxusercontent.com/p/thumb/ACyAtyd_R9r5oVkfdauyaX3UvoXennbqJnIYR8BJNBoelHEpYUNRHogwXw7LNfyiGjU3cJ-gjVVGkOEC_IxqXdV-qj_AmqT2paXQ0gp5VE4eL6USO2A9KSlzfOjdp3dIpK4SUC-f-PoUqdshN2oWlVTK96k9EplJCGYCgEnmKa2FrVjGzaokAGS2prfbA6h-Gey_AlHCY2iwNhRHpQR7gQ0ocP5nuhZu4cR8eof26lII0IXK2iKIoSvl-LZ1j4uRp5BvDqwW1WFfLP0YggoefOOR3D2ZYqTgv38omw3U0rC0QTqhMwBNLmX-UWnV4oGHoSZgH-Gsylf61Bl0g7AoxAc6dMZE_ybX7-Se032VvkOOfA/p.jpeg"
        }
    ],
    "other_product_image_locator_3": [
        {
            "media_location": "https://ucc2fbe67ce0930dbe08887a890b.previews.dropboxusercontent.com/p/thumb/ACzZizv4ARRJZTJeq6AhntSBk2a9rnz-EoKDDZBhJzBZQCjT7f7MLbCilgv108uwHHi96FQ3pH7eM5VM70qaHOu5e7cPK942x5EbYk73CdChZ8WUpwA9p9pqlLLaLrunK_OZEi9nLjvZT-ouuRE89Pv5D3aQsAUmcuE1UR7o-6mQZLBU_mIQP0de6R5AfvUHuTxAi_seEI5iXDTu-QoudvbcDWld950ak1cyZeKsbt3EkEsLlaD3Mj4L7cS2o1YiMCERkVtUbYCaF_9Blj7JKOwuAwGBNiT9S-viu0qoJxnbZHACXgW4_WQ7HRSkmYKYT0_-AF4MP2tz_scSyD8JulqmBVqy8SZhek3zEaAmSb29PQ/p.jpeg"
        }
    ],
    "other_product_image_locator_4": [
        {
            "media_location": "https://uc13e75f3d79a6f2d3fd52316c91.previews.dropboxusercontent.com/p/thumb/ACwH2GIpJ_1GIneduh_B8VkNExo_DG43mY7wZvXJebIE0I1-hygZUuc27dQkC5DT1Bbuh3P1p_7fE86reoG3xaNa37aOh2-WPyND2Hz3W8XxJIVqFpwsjEzlfpLFkDkE_BzbIO9ECH8Jr7U92BqTPWig5PyuNPHRv7vNjwwhUi5RT1JpVtiv6jk9gFEV2yipd6s2havYYLHOj3sP9jVbuC4hVTcg6qdVPEC2NCM1DEFrMLgeJicByLSM_fbfa5YYi_y4tSiW0p-BdNEFmvKm-99ZF74UZ9bhUv1qlSCWZgRups-XwRRHJL6DkBNYcwQbzZtj410gfRcPezdzc1G65B4litstxJRPu9RSq4JRgz2Z_A/p.jpeg"
        }
    ],
    "other_product_image_locator_5": [
        {
            "media_location": "https://ucfae592181f45569334ca263576.previews.dropboxusercontent.com/p/thumb/ACyg8wIbjcEYbxyiUDs2Al57NwudOLOjmI7nYm2oa1UVBZoTqtuaGoBTRdk4Pc_kLck-jYQlzgZdS5_dxOjUPx3iNLfLr3eq9zKIXQmZhkfvRp1agwiNhTIe12KA8kvUEEH5RY5eMspNnosVzIV3BwPbSEVTiyWgSGLPyeHu-yTRWlkV9IK4RWyn4h3KVFG3Oe2vBeqmGwq9jUGfo8A8pBBq7qInDP1QGCDhObBhLQvWBNWVBXbTUefX2k-Zanfojmy18z8z3i5Hvs_4GYmMWeaBYwzoBGdCjbN45iRURPS4Fd745OmkzNqLe-WeMFV804pV5VW_q3rHkT49iSPc__c6eIJkGTWvoYqylZyE_vnjgg/p.jpeg"
        }
    ],
    "other_product_image_locator_6": [
        {
            "media_location": "https://uc4dc27f9af26f5abe5711127bc6.previews.dropboxusercontent.com/p/thumb/ACxOmUMaos7Yen1SK77QCw1wy318ywH8YGBoiWEXJ-zltWDPCjKw36RhBS4DLJb0Ud8oXuLf9_x4SY8eDxeYRyr8mzpJnl3o8SZJw_YXJRDxoOSZM7A_2EwE9MPtG01ra0czFeisrYgpTtAzxJF5JdeHt4ZJpdGIpg-eGA2mN_-y3m7Ss2d5tf2CHwsfWogOrtK9_8Xbbjp2sAyW2Dnw2J1K-NZZHQeY7kGGt-v7ywZ3Lt-tKNrFq7Ni5OzRTG1J85jjs0zNNWECJKKTt2x9bLpBowgD7PXX53t1b2eukN81qPpP2y1iq8ee_l1CUahrsdkO2lz6EKPVMPFMEjDHkebCtRUuURCs056kcfldgi4Cbw/p.jpeg"
        }
    ],
    "other_product_image_locator_7": [
        {
            "media_location": "https://ucb7764344ffa302619a0f79f37c.previews.dropboxusercontent.com/p/thumb/ACx_26HZ5VoTI8TGbYhR2uFSFMDb7DjQP6VJWxYEiMKDYkbpQv7JD-VbQS1o9H7EaEGaW-iFSvYWqV5Ua6p5mDlm-kUHgkQbYW3V_tovwABweYO-hvij6ycH2qL_dFupCeEttkp7QOW4HVT5-8qcYk4npz2P0xkWzGOD1XmF_AqtrL9njjJHIG4ELuUkzaeBAsVzUtamnLkMSWKvswwQu6eQ46InNRD2c8LwQu4Bm8ZAPAao3ypQcIxlsbTnPjLD1o5fnJ7Jxo-ef9M6eKqA3_AsIsxYA_v8BjFtnzofyIr_ytqIDw_i--24ySAitdicZMHjjIq14CcLBpumr84DAVGglQecWhOvDe0JOZ_jrnAp1Q/p.jpeg"
        }
    ],
    "other_product_image_locator_8": [
        {
            "media_location": "https://uc542619256cf0e40077ede6e218.previews.dropboxusercontent.com/p/thumb/ACyBrqPHQIFNXZ6AcwJse52YgzpSjFlLVcXHkm4F7-ADUvVae-miYPJL2lGZ4XeTceHuRAdmLfOk5WPkpwH7xyYI8G6WYQqe6kxIqXDesP1yA5adie25-8jBvjUh3tCS2DpkrKDcYY_7MhOBq68s0Teejd_U8Pj1a3jEWwFYiEo_olUELNRXiPgSz8l2GG7eKROfnuZDJ-5g6RnkApnB7CApJZ74j2OGm15SCjN-Ou0b_bDWqaVC4joGC_JWJ4QIKGTxwEwXqg0BPMK7LGtTaHfS-Tf5DFK2N7hHgJIy6kJUtlvtN15NRJ2WQZYLz5Cv98XLe4uhRO6nS_gW9g3X-pHt-HgJi9hmSArrdJacEHVx9A/p.jpeg"
        }
    ],
    "model_number": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "SPKR STAND TEST LIST MIR-MN001"
        }
    ],
    "manufacturer": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "5 CORE"
        }
    ],
    "style": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Adjustable Boom Stand"
        }
    ],
    "material": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Metal"
        }
    ],
    "part_number": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "SPKR STAND TEST LIST MIR-PN001"
        }
    ],
    "base_type": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "Tripod"
        }
    ],
    "batteries_included": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "false"
        }
    ],
    "fulfillment_availability": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "quantity": "100",
            "fulfillment_channel_code": "DEFAULT"
        }
    ],
    "purchasable_offer": [
        {
            "currency": "USD",
            "marketplace_id": "ATVPDKIKX0DER",
            "our_price": [
                {
                    "schedule": [
                        {
                            "value_with_tax": "50"
                        }
                    ]
                }
            ]
        }
    ],
    "condition_type": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "new_new"
        }
    ],
    "list_price": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "currency": "USD",
            "value": "60"
        }
    ],
    "item_package_dimensions": [
        {
            "length": {
                "value": "21",
                "unit": "inches"
            },
            "width": {
                "value": "22",
                "unit": "inches"
            },
            "height": {
                "value": "23",
                "unit": "inches"
            }
        }
    ],
    "item_package_weight": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1.8",
            "unit": "kilograms"
        }
    ],
    "country_of_origin": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "US"
        }
    ],
    "warranty_description": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1-year limited warranty against manufacturing defects"
        }
    ],
    "batteries_required": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "false"
        }
    ],
    "supplier_declared_dg_hz_regulation": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "not_applicable"
        }
    ],
    "item_weight": [
        {
            "language_tag": "en_US",
            "marketplace_id": "ATVPDKIKX0DER",
            "value": "1.2",
            "unit": "kilograms"
        }
    ]
}';

    $amazonData = json_decode($json, true);

    $getFirstValue = fn($key) => $amazonData[$key][0]['value'] ?? null;

    // --- Basic Info ---
    $title = $getFirstValue('item_name');
    $description = $getFirstValue('product_description') ?: 'Professional-grade speaker stand.';
    $vendor = $getFirstValue('brand') ?: '5 CORE';
    $productType = $getFirstValue('item_type_keyword') ?: 'Speaker Stand';

    // --- Pricing ---
    $price = $amazonData['purchasable_offer'][0]['our_price'][0]['schedule'][0]['value_with_tax'] ?? '50.00';
    $listPrice = $getFirstValue('list_price');

    // --- Identifiers ---
    $upc = null;
    foreach ($amazonData['externally_assigned_product_identifier'] ?? [] as $id) {
        if (($id['type'] ?? '') === 'upc') {
            $upc = $id['value'];
            break;
        }
    }
    $sku = $getFirstValue('model_number') ?: $getFirstValue('part_number') ?: '5CORE-SPKR-STAND';

    // --- Weight (convert kg → grams) ---
    $itemWeightKg = (float)($amazonData['item_weight'][0]['value'] ?? 1.2);
    $grams = round($itemWeightKg * 1000);

    // --- IMAGES: SAFE & CORRECT FORMAT FOR CREATE ---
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
                'alt' => '5 Core Adjustable Speaker Stand - Professional Audio Equipment'
            ];
        }
    }

    if (empty($images)) {
        \Log::warning('No images provided for product: ' . $title);
    }

    // --- Description with bullet points ---
    $bulletHtml = '';
    if (!empty($amazonData['bullet_point'])) {
        $bullets = array_map(fn($bp) => '<li>' . htmlspecialchars($bp['value']) . '</li>', $amazonData['bullet_point']);
        $bulletHtml = '<ul>' . implode('', $bullets) . '</ul>';
    }
    $bodyHtml = '<p>' . nl2br(htmlspecialchars($description)) . '</p>' . $bulletHtml;

    // --- Variant (single) ---
    $variant = [
        'option1' => 'Default Title',
        'price' => $price,
        'compare_at_price' => $listPrice ?: null,
        'sku' => $sku,
        'barcode' => $upc,
        'grams' => $grams,
        'weight' => $itemWeightKg,
        'weight_unit' => 'kg',
        'inventory_quantity' => 100,
        'inventory_management' => 'shopify',
        'inventory_policy' => 'deny',
        'fulfillment_service' => 'manual',
        'requires_shipping' => true,
        'taxable' => true,
    ];

    // --- Final Payload ---
    $productData = [
        'title' => $title,
        'body_html' => $bodyHtml,
        'vendor' => $vendor,
        'product_type' => $productType,
        'status' => 'active',
        'variants' => [$variant],
        'images' => $images,
        'tags' => implode(', ', array_filter([
            $getFirstValue('style'),
            $getFirstValue('material'),
            $getFirstValue('base_type'),
            'Heavy Duty', 'Tripod', 'DJ Equipment'
        ])),
    ];

    // ✅ Create product with images included
    $result = $shopify->createProduct($productData);

    return response()->json($result);
}


public function storeProduct1(ShopifyService $shopify)
{
    $productData = [
        'title' => 'V3 - Test Product V3',
        'body_html' => '<strong>Good product!</strong>',
        'vendor' => 'Your Brand',
        'product_type' => 'Accessories',
        'variants' => [
            ['price' => '19.99', 'sku' => 'SKU123']
        ]
    ];

    $result = $shopify->createProduct($productData);

    return response()->json($result);
}

}
