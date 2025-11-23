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

    'fingerprint' => [
        'secret_key' => env('FINGERPRINT_SECRET_KEY'),
        'region' => env('FINGERPRINT_REGION', 'eu'), // eu, us, ap
    ],

];
