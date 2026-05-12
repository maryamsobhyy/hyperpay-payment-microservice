<?php

return [
    'default_gateway' => env('PAYMENT_GATEWAY', 'hyperpay'),

    'rate_limit_per_minute' => (int) env('PAYMENT_RATE_LIMIT_PER_MINUTE', 120),

    'callback' => [
        'timeout_seconds' => (int) env('PAYMENT_CALLBACK_TIMEOUT', 10),
    ],

    'subscription' => [
        'default_amount' => (float) env('SUBSCRIPTION_DEFAULT_AMOUNT', 1.00),
        'default_currency' => env('SUBSCRIPTION_DEFAULT_CURRENCY', 'SAR'),
        'default_payment_mode' => env('SUBSCRIPTION_DEFAULT_PAYMENT_MODE', 'visa'),
    ],

    'hyperpay' => [
        'base_url' => env('HYPERPAY_BASE_URL', 'https://eu-test.oppwa.com/v1'),
        'secret_token' => env('HYPERPAY_SECRET_TOKEN', ''),
        'test_mode' => (bool) env('HYPERPAY_TEST_MODE', true),
        'webhook_secret' => env('HYPERPAY_WEBHOOK_SECRET', ''),
        'entity_ids' => [
            'visa' => env('HYPERPAY_VISA_ENTITY_ID', ''),
            'mada' => env('HYPERPAY_MADA_ENTITY_ID', env('HYPERPAY_VISA_ENTITY_ID', '')),
        ],
    ],
];

