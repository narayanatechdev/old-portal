<?php
return [

    'gateway1' => [
        'public_key'  => env('STRIPE_PUBLIC_KEY_1'),
        'secret_key'  => env('STRIPE_SECRET_KEY_1'),
        'webhook'     => env('STRIPE_WEBHOOK_SECRET_1'),
    ],

    'gateway2' => [
        'public_key'  => env('STRIPE_PUBLIC_KEY_2'),
        'secret_key'  => env('STRIPE_SECRET_KEY_2'),
        'webhook'     => env('STRIPE_WEBHOOK_SECRET_2'),
    ],

];
