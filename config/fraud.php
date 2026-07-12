<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Delivery success meter
    |--------------------------------------------------------------------------
    */

    // Driver for phone delivery-history lookups: "null" disables lookups,
    // "http" calls the configured checker API (e.g. fraudbd.com).
    'driver' => env('FRAUD_CHECK_DRIVER', 'null'),

    'endpoint' => env('FRAUD_CHECK_ENDPOINT'),

    'api_key' => env('FRAUD_CHECK_API_KEY'),

    // Hours a cached phone history stays fresh.
    'cache_ttl_hours' => (int) env('FRAUD_CACHE_TTL_HOURS', 24),

    // Success-rate thresholds for the badge.
    'green_threshold' => 0.80,
    'red_threshold' => 0.50,

    // Duplicate-order warning window and total tolerance.
    'duplicate_window_hours' => 24,
    'duplicate_total_tolerance' => 0.10,

];
