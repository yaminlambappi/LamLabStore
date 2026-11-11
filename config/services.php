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

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'gumroad' => [
        // Personal access token (scope: view_sales) used to read sales back from the API.
        'access_token' => env('GUMROAD_ACCESS_TOKEN'),
        // Your Gumroad seller ID; pings for any other seller are rejected.
        'seller_id' => env('GUMROAD_SELLER_ID'),
        // Secret path segment of the webhook URL: /webhooks/gumroad/{token}
        'webhook_token' => env('GUMROAD_WEBHOOK_TOKEN'),
        // Ping signing secret from Gumroad settings (X-Gumroad-Signature header).
        'signing_secret' => env('GUMROAD_SIGNING_SECRET'),
        // Maximum accepted clock skew for signed pings, in seconds.
        'signature_tolerance' => (int) env('GUMROAD_SIGNATURE_TOLERANCE', 300),
        'api_url' => env('GUMROAD_API_URL', 'https://api.gumroad.com/v2'),
        'timeout' => (int) env('GUMROAD_API_TIMEOUT', 10),
    ],

    'sms' => [
        'reve' => [
            'url' => env('SMS_REVE_URL'),
            'api_key' => env('SMS_REVE_API_KEY'),
            'secret_key' => env('SMS_REVE_SECRET_KEY'),
            'sender_id' => env('SMS_REVE_SENDER_ID'),
        ],
        'elitbuz' => [
            'url' => env('SMS_ELITBUZ_URL'),
            'api_key' => env('SMS_ELITBUZ_API_KEY'),
            'sender_id' => env('SMS_ELITBUZ_SENDER_ID'),
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
