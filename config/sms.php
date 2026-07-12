<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SMS notifications
    |--------------------------------------------------------------------------
    */

    // "log" writes messages to the log (dev); "http" posts to any BD bulk-SMS
    // provider endpoint (config-driven, provider-agnostic).
    'driver' => env('SMS_DRIVER', 'log'),

    'endpoint' => env('SMS_ENDPOINT'),

    'api_key' => env('SMS_API_KEY'),

    'sender_id' => env('SMS_SENDER_ID'),

    // Credits granted to newly registered tenants.
    'initial_credits' => (int) env('SMS_INITIAL_CREDITS', 20),

    /*
    | Notification events with default templates. Placeholders:
    | {customer_name} {order_number} {total} {shop_name} {tracking_id} {courier}
    */
    'events' => [
        'order_confirmed' => [
            'label' => 'Order confirmed (on approval)',
            'template' => 'Dear {customer_name}, your order {order_number} of Tk {total} at {shop_name} has been confirmed. Thank you!',
        ],
        'order_shipped' => [
            'label' => 'Order shipped (with tracking)',
            'template' => 'Dear {customer_name}, your order {order_number} has been shipped via {courier}. Tracking ID: {tracking_id}.',
        ],
        'order_delivered' => [
            'label' => 'Order delivered',
            'template' => 'Dear {customer_name}, your order {order_number} has been delivered. Thanks for shopping with {shop_name}!',
        ],
    ],

];
