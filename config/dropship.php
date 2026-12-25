<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Dropshipper Discount
    |--------------------------------------------------------------------------
    |
    | Diskon yang diberikan ke dropshipper dari harga normal (HET).
    | Default: 15%
    |
    */
    'discount_percent' => env('DROPSHIP_DISCOUNT', 15),

    /*
    |--------------------------------------------------------------------------
    | Minimum Order
    |--------------------------------------------------------------------------
    |
    | Minimum order untuk dropshipper. Set 0 jika tidak ada minimum.
    |
    */
    'min_order' => env('DROPSHIP_MIN_ORDER', 0),

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    |
    | Pengaturan upload file resi.
    |
    */
    'upload' => [
        'max_size' => env('DROPSHIP_UPLOAD_MAX_SIZE', 2048), // KB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'webp'],
    ],
];
