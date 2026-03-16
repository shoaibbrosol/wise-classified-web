<?php
return [
    'mode' => env('JAZZ_CASH_MODE', 'production'),

    'sandbox' => [
        'merchant_id' => env('JAZZ_CASH_ID'),
        'password' => env('JAZZ_CASH_PASSWORD'),
        'hash_key' => env('JAZZ_CASH_HASHKEY'),
        'post_url' => 'https://sandbox.jazzcash.com.pk/ApplicationAPI/Api',
    ],

    'production' => [
        'merchant_id' => env('JAZZ_CASH_ID'),
        'password' => env('JAZZ_CASH_PASSWORD'),
        'hash_key' => env('JAZZ_CASH_HASHKEY'),
        'post_url' => 'https://payments.jazzcash.com.pk/ApplicationAPI/Api',
    ],
];
?>