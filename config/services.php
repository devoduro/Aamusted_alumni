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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        'merchant_email' => env('PAYSTACK_MERCHANT_EMAIL'),
        'currency' => env('PAYSTACK_CURRENCY', 'GHS'), // Default to NGN if not specified
    ],

    'mnotify' => [
        'api_key' => env('MNOTIFY_API_KEY'),
        'sender_id' => env('MNOTIFY_SENDER_ID'),
        'base_url' => 'https://sms.pastechsolutions.com',
    ],

    // Speso (https://business.speso.co): SMS + mobile money collections. One API key serves both.
    // Same integration as drezwel_app.
    'sms' => [
        // 'speso' sends through Speso; anything else keeps the legacy MNotify/Pastech gateway.
        'provider' => env('SMS_PROVIDER', 'mnotify'),
    ],

    'speso_sms' => [
        'api_key'   => env('SPESO_API_KEY'),
        'sender_id' => env('SPESO_SMS_SENDER_ID', 'USTED'),
        'base_url'  => env('SPESO_BASE_URL', 'https://business.speso.co/api/v1'),
    ],

    'speso' => [
        'base_url'       => env('SPESO_BASE_URL', 'https://business.speso.co/api/v1'),
        'api_key'        => env('SPESO_API_KEY'),
        'webhook_secret' => env('SPESO_WEBHOOK_SECRET'),
        'callback_url'   => env('SPESO_CALLBACK_URL'),
        // Minutes an unanswered MoMo prompt is kept before the invoice goes back to "pending".
        'credits_per_ghs' => (float) env('SMS_CREDITS_PER_GHS', 10),
        'prompt_timeout' => (int) env('SPESO_PROMPT_TIMEOUT', 30),
    ],

];
