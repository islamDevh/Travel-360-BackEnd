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

    'socialite' => [
        'google' => [
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect' => env('GOOGLE_CALLBACK_URL'),
        ],

        'facebook' => [
            'client_id' => env('FACEBOOK_CLIENT_ID'),
            'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
            'redirect' => env('FACEBOOK_CALLBACK_URL'),
        ],

        'apple' => [
            'client_id' => env('APPLE_CLIENT_ID'),
            'client_secret' => env('APPLE_CLIENT_SECRET'),
            'redirect' => env('APPLE_CALLBACK_URL'),
        ],
    ],

    'paytap' => [
        'url'            => env('PAYTABS_URL', 'https://secure-egypt.paytabs.com'),
        'key'            => env('paytabs_server_key', ''),
        'merchant_email' => env('PAYTABS_MERCHANT_EMAIL', ''),
        'currency'       => env('PAYTABS_CURRENCY', 'EGP'),
        'language'       => env('PAYTABS_LANGUAGE', 'en'),
        'profile_id'     => env('paytabs_profile_id', ''),
        'region'         => env('paytabs_region', 'EGY'),
        'return_url'     => env('PAYTABS_RETURN_URL', ''),
        'callback_url'   => env('PAYTABS_CALLBACK_URL', config('app.url') . '/webhook/paytap'),
    ],

];
