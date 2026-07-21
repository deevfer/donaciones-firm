<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'cybersource' => [
        'environment' => env('CYBERSOURCE_ENVIRONMENT', 'test'),
        'checkout_flow' => env('CYBERSOURCE_CHECKOUT_FLOW', 'secure_acceptance'),
        'currency' => env('CYBERSOURCE_CURRENCY', 'GTQ'),
        'locale' => env('CYBERSOURCE_LOCALE', 'es'),
        'transaction_type' => env('CYBERSOURCE_TRANSACTION_TYPE', 'sale'),
        'payment_method' => env('CYBERSOURCE_PAYMENT_METHOD', 'card'),
        'payment_endpoint' => env('CYBERSOURCE_PAYMENT_ENDPOINT', '/pts/v2/payments'),
        'token_field' => env('CYBERSOURCE_TOKEN_FIELD', 'token_information'),
        'flex_library_url' => env('CYBERSOURCE_FLEX_LIBRARY_URL', 'https://flex.cybersource.com/cybersource/assets/microform/0.11/flex-microform.min.js'),
        'unified_checkout_library_url' => env('CYBERSOURCE_UNIFIED_CHECKOUT_LIBRARY_URL', 'https://flex.cybersource.com/cybersource/assets/unified-checkout/0.34/Accept.js'),
        'target_origin' => env('CYBERSOURCE_TARGET_ORIGIN'),
        'test' => [
            'merchant_id' => env('CYBERSOURCE_TEST_MERCHANT_ID', env('CYBERSOURCE_MERCHANT_ID')),
            'api_key_id' => env('CYBERSOURCE_TEST_API_KEY_ID'),
            'shared_secret_key' => env('CYBERSOURCE_TEST_API_SHARED_SECRET_KEY'),
            'host' => env('CYBERSOURCE_TEST_HOST', 'apitest.visaacceptance.com'),
        ],
        'production' => [
            'merchant_id' => env('CYBERSOURCE_PRODUCTION_MERCHANT_ID'),
            'api_key_id' => env('CYBERSOURCE_PRODUCTION_API_KEY_ID'),
            'shared_secret_key' => env('CYBERSOURCE_PRODUCTION_API_SHARED_SECRET_KEY'),
            'host' => env('CYBERSOURCE_PRODUCTION_HOST', 'api.visaacceptance.com'),
        ],
        'secure_acceptance' => [
            'test' => [
                'profile_id' => env('CYBERSOURCE_TEST_PROFILE_ID') ?: env('CYBERSOURCE_TEST_MERCHANT_ID'),
                'access_key' => env('CYBERSOURCE_TEST_ACCESS_KEY') ?: env('CYBERSOURCE_TEST_API_KEY_ID'),
                'secret_key' => env('CYBERSOURCE_TEST_SECRET_KEY') ?: env('CYBERSOURCE_TEST_API_SHARED_SECRET_KEY'),
                'endpoint' => env('CYBERSOURCE_TEST_SECURE_ACCEPTANCE_ENDPOINT', 'https://testsecureacceptance.cybersource.com/silent/pay'),
            ],
            'production' => [
                'profile_id' => env('CYBERSOURCE_PRODUCTION_PROFILE_ID') ?: env('CYBERSOURCE_PRODUCTION_MERCHANT_ID'),
                'access_key' => env('CYBERSOURCE_PRODUCTION_ACCESS_KEY') ?: env('CYBERSOURCE_PRODUCTION_API_KEY_ID'),
                'secret_key' => env('CYBERSOURCE_PRODUCTION_SECRET_KEY') ?: env('CYBERSOURCE_PRODUCTION_API_SHARED_SECRET_KEY'),
                'endpoint' => env('CYBERSOURCE_PRODUCTION_SECURE_ACCEPTANCE_ENDPOINT', 'https://secureacceptance.cybersource.com/silent/pay'),
            ],
        ],
    ],

];
