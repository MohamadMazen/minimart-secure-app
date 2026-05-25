<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file stores credentials and configuration settings
    | for third-party services used by the application.
    |
    | Common services include:
    | - Mailgun
    | - Postmark
    | - Amazon SES
    |
    | Credentials are typically stored in the .env file
    | for security purposes.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Mailgun Configuration
    |--------------------------------------------------------------------------
    |
    | Mailgun is an email delivery service used for sending
    | transactional and marketing emails.
    |
    */

    'mailgun' => [

        // Mailgun domain name
        'domain' => env('MAILGUN_DOMAIN'),

        // Mailgun API secret key
        'secret' => env('MAILGUN_SECRET'),

        // Mailgun API endpoint
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),

        // Connection scheme (http or https)
        'scheme' => 'https',
    ],

    /*
    |--------------------------------------------------------------------------
    | Postmark Configuration
    |--------------------------------------------------------------------------
    |
    | Postmark is an email delivery service focused on
    | transactional emails.
    |
    */

    'postmark' => [

        // Postmark API token
        'token' => env('POSTMARK_TOKEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Amazon SES Configuration
    |--------------------------------------------------------------------------
    |
    | Amazon Simple Email Service (SES) configuration.
    |
    | Used for scalable and reliable email sending through AWS.
    |
    */

    'ses' => [

        // AWS access key ID
        'key' => env('AWS_ACCESS_KEY_ID'),

        // AWS secret access key
        'secret' => env('AWS_SECRET_ACCESS_KEY'),

        // AWS service region
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];