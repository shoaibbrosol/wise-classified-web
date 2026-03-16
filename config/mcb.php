<?php

return [
    'mode' => env('MCB_MODE', 'sandbox'),
    'sandbox' => [
        'merchant_id' => env('MCB_MERCHANT_ID', ''),
        'api_username' => env('MCB_API_USERNAME', ''),
        'api_password' => env('MCB_API_PASSWORD', ''),
        'return_url' => env('MCB_RETURN_URL', ''),
        'test_mode' => env('MCB_TEST_MODE', true),
    ],
    'production' => [
        'merchant_id' => env('MCB_MERCHANT_ID', ''),
        'api_username' => env('MCB_API_USERNAME', ''),
        'api_password' => env('MCB_API_PASSWORD', ''),
        'return_url' => env('MCB_RETURN_URL', ''),
        'test_mode' => env('MCB_TEST_MODE', false),
    ],
];