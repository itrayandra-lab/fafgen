<?php

return [
    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'snap_script_url' => env('MIDTRANS_SNAP_SCRIPT_URL', 'https://app.sandbox.midtrans.com/snap/snap.js'),
    'snap_redirect_url' => env('MIDTRANS_SNAP_REDIRECT_URL', 'https://app.sandbox.midtrans.com/snap/v2/vtweb/'),
    'is_sanitized' => true,
    'is_3ds' => true,
];
