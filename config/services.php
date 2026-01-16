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
    'paymob' => [
        'apiKey' => '#',
        'integrationId' => '#',
        'iframeId' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'secretKey' => '#',
        'publicKey' => '#',
    ],
    
    'Fawry' => [
        'merchant_code' => '#',
        'security_key'  => '#',
        'base_url'      => 'https://atfawry.fawrystaging.com',
    ],
    
    
    'PayPal' => [
        'client_id' => 'Ach8jteBZLyw0TXtAIzpjmFbFWCs0JMsmQv8dxe8HuUIfElGJcuuQ7iHsOaeB3kdQVPLXMX04Rno8_kH',
        'client_secret' => 'EAIMvFa_ztz8yG_asltbOBs4ZY4OC-MjsSsqMzrkgSzzhuWK9yZGsYtq8-brfokdhJpGLpwxLIMJlK2t',
        'base_url' => 'https://api-m.sandbox.paypal.com'
    ],
    
    

];
