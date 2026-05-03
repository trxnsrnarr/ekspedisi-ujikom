<?php

return [
    'api_key' => env('RAJAONGKIR_API_KEY', 'YOUR_API_KEY'),
    'account_type' => env('RAJAONGKIR_ACCOUNT_TYPE', 'starter'), // starter, basic, pro
    'base_url' => [
        'starter' => 'https://api.rajaongkir.com/starter/',
        'basic' => 'https://api.rajaongkir.com/basic/',
        'pro' => 'https://api.rajaongkir.com/pro/',
    ],
];