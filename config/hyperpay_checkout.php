<?php

// Public URL shoppers use (must match WPWL redirect / form action); avoid mismatched APP_URL.
$publicRaw = trim((string) (env('HYPERPAY_CHECKOUT_PUBLIC_URL') ?: env('APP_URL', 'http://localhost')));
if ($publicRaw !== '' && ! preg_match('#^https?://#i', $publicRaw)) {
    $publicRaw = 'http://' . $publicRaw;
}
$publicRoot = rtrim($publicRaw, '/');

return [

    /*
    |--------------------------------------------------------------------------
    | COPYandPAY web checkout (OPPWA HyperPay)
    |--------------------------------------------------------------------------
    |
    | Set HYPERPAY_* values in .env (never commit real tokens).
    |
    */

    'base_url' => rtrim(env('HYPERPAY_CHECKOUT_BASE_URL', 'https://eu-test.oppwa.com/v1'), '/'),

    'access_token' => env('HYPERPAY_CHECKOUT_ACCESS_TOKEN', ''),

    'entity_ids' => [
        'visa' => env('HYPERPAY_CHECKOUT_ENTITY_VISA', ''),
        'mada' => env('HYPERPAY_CHECKOUT_ENTITY_MADA', env('HYPERPAY_CHECKOUT_ENTITY_VISA', '')),
    ],

    'currency' => env('HYPERPAY_CHECKOUT_CURRENCY', 'SAR'),

    'payment_type' => env('HYPERPAY_CHECKOUT_PAYMENT_TYPE', 'DB'),

    // Live: set empty or omit in .env so POST /checkouts does not send testMode (required for production).
    'test_mode' => env('HYPERPAY_CHECKOUT_TEST_MODE', 'EXTERNAL'),

    /*
     * HyperPay test integration (per onboarding email): send
     * customParameters[3DS2_enrolled]=true and customParameters[3DS2_flow]=challenge with testMode=EXTERNAL.
     * Set false only if support explicitly tells you to omit them.
     */
    'send_three_ds2_enrolled' => filter_var(
        env('HYPERPAY_CHECKOUT_SEND_3DS2_ENROLLED', true),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
     * COPYandPAY status GET: some test merchants require ?entityId=, others return 200.300.404 when it is sent.
     * Default true. HyperPayService retries the opposite automatically if the first attempt fails.
     */
    'payment_status_include_entity_id' => filter_var(
        env('HYPERPAY_CHECKOUT_STATUS_INCLUDE_ENTITY_ID', true),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
     * COPYandPAY: the return URL belongs on the WPWL <form action="..."> only.
     * If you also send shopperResultUrl on prepare checkout, HyperPay may lock it and later
     * GET .../payment?entityId= can fail with parameterErrors shopperResultUrl "cannot be overwritten".
     * Set true only if HyperPay explicitly requires it for your integration (non-COPYandPAY).
     */
    'prepare_send_shopper_result_url' => filter_var(
        env('HYPERPAY_CHECKOUT_PREPARE_SEND_SHOPPER_RESULT_URL', false),
        FILTER_VALIDATE_BOOLEAN
    ),

    'default_amount' => (int) env('HYPERPAY_CHECKOUT_DEFAULT_AMOUNT_SAR', 100),

    'default_channel' => env('HYPERPAY_CHECKOUT_DEFAULT_CHANNEL', 'visa'),

    'widget_base' => rtrim(env('HYPERPAY_CHECKOUT_WIDGET_ORIGIN', 'https://eu-test.oppwa.com/v1'), '/'),

    'public_url' => $publicRoot,

    'shopper_result_path' => env('HYPERPAY_CHECKOUT_SHOPPER_RESULT_PATH', '/payment/result'),

    'billing' => [
        'street' => env('HYPERPAY_CHECKOUT_BILLING_STREET', 'King Fahd Road'),
        'city' => env('HYPERPAY_CHECKOUT_BILLING_CITY', 'Riyadh'),
        'state' => env('HYPERPAY_CHECKOUT_BILLING_STATE', 'Riyadh'),
        'country' => env('HYPERPAY_CHECKOUT_BILLING_COUNTRY', 'SA'),
        'postcode' => env('HYPERPAY_CHECKOUT_BILLING_POSTCODE', '12211'),
    ],

    'customer' => [
        'email' => env('HYPERPAY_CHECKOUT_CUSTOMER_EMAIL', 'shopper@example.com'),
        'given_name' => env('HYPERPAY_CHECKOUT_CUSTOMER_GIVEN', 'Sara'),
        'surname' => env('HYPERPAY_CHECKOUT_CUSTOMER_SURNAME', 'AlQahtani'),
    ],

];
