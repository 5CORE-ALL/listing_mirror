<?php

return [
    'Amazon' => [
        'marketplace_id' => env('SPAPI_LWA_MARKETPLACE_ID'),
        'seller_id'=> env('SPAPI_LWA_SELLER_ID'),
        'access_token'=>env('SPAPI_LWA_REFRESH_TOKEN'),
    ],
    // 'etsy' => [
    //     // Future-proof for other channels
    // ],
];

