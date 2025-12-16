<?php
return [
    'gateway1' => [
        'public_key' => env('STRIPE_GATEWAY1_PUBLIC_KEY'),
        'secret_key' => env('STRIPE_GATEWAY1_SECRET_KEY'),
        'webhook_secret' => env('STRIPE_GATEWAY1_WEBHOOK_SECRET'),
    ],
    'gateway2' => [
        'public_key' => env('STRIPE_GATEWAY2_PUBLIC_KEY'),
        'secret_key' => env('STRIPE_GATEWAY2_SECRET_KEY'),
        'webhook_secret' => env('STRIPE_GATEWAY2_WEBHOOK_SECRET'),
    ],
];