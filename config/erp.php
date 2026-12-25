<?php

return [
    'enabled'           => env('ERP_ENABLED', false),
    'base_url'          => env('ERP_BASE_URL', ''),
    'api_key'           => env('ERP_API_KEY', ''),
    'timeout'           => env('ERP_TIMEOUT', 15),
    'employee_check_key' => env('ERP_EMPLOYEE_CHECK_KEY', ''),
];
