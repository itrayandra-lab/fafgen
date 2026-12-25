<?php

return [
    'enabled'  => env('POS_ENABLED', false),
    'base_url' => env('POS_BASE_URL', 'https://pos.example.com'),
    'api_key'  => env('POS_API_KEY', ''),
    'timeout'  => env('POS_TIMEOUT', 15),
];
