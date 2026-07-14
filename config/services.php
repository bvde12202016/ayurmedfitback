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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
	'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'), //Google API
        'client_secret' => env('GOOGLE_CLIENT_SECRET'), //Google Secret
        'redirect' => env('GOOGLE_REDIRECT_URI', 'https://ayurmedfit.com/auth/callback/'),
     ],

    'razorpay' => [
        'key' => env('RAZORPAY_CLIENT_KEY', env('RAZORPAY_KEY')),
        'secret' => env('RAZORPAY_CLIENT_SECRET', env('RAZORPAY_SECRET')),
    ],

    'shiprocket' => [
        'email' => env('SHIPROCKET_EMAIL'),
        'password' => env('SHIPROCKET_PASSWORD'),
        'channel' => env('SHIPROCKET_CHANNEL'),
        'pickup_location' => env('PICKUP_LOCATION', 'Kehariga'),
    ],

    'tawkto' => [
        'property_id' => env('TAWKTO_PROPERTY_ID'),
        'widget_id' => env('TAWKTO_WIDGET_ID'),
        'widget_url' => env('TAWK_TO_WIDGET_URL'),
    ],

];
