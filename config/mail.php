<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | Defines the default mailer used by Laravel to send emails.
    |
    | The selected mailer must exist in the "mailers" array below.
    |
    | Example .env:
    | MAIL_MAILER=smtp
    |
    */

    'default' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all mail drivers used by your application.
    |
    | Laravel supports several mail transport drivers including:
    | - SMTP
    | - Sendmail
    | - Mailgun
    | - Amazon SES
    | - Postmark
    | - Log
    | - Array
    |
    | Multiple mailers can be configured and selected when needed.
    |
    */

    'mailers' => [

        /*
        |--------------------------------------------------------------------------
        | SMTP Mailer
        |--------------------------------------------------------------------------
        |
        | Sends emails using the SMTP protocol.
        |
        | Common providers:
        | - Gmail
        | - Mailtrap
        | - Mailgun
        | - Outlook
        |
        */

        'smtp' => [

            // Mail transport driver
            'transport' => 'smtp',

            // Optional mail server URL
            'url' => env('MAIL_URL'),

            // SMTP host address
            'host' => env('MAIL_HOST', 'smtp.mailgun.org'),

            // SMTP server port
            'port' => env('MAIL_PORT', 587),

            // Encryption type (tls/ssl/null)
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),

            // SMTP username
            'username' => env('MAIL_USERNAME'),

            // SMTP password
            'password' => env('MAIL_PASSWORD'),

            // Connection timeout
            'timeout' => null,

            // Local domain used for EHLO command
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Amazon SES Mailer
        |--------------------------------------------------------------------------
        |
        | Sends emails using Amazon Simple Email Service (SES).
        |
        */

        'ses' => [

            // Mail transport driver
            'transport' => 'ses',
        ],

        /*
        |--------------------------------------------------------------------------
        | Postmark Mailer
        |--------------------------------------------------------------------------
        |
        | Sends emails using the Postmark email service.
        |
        */

        'postmark' => [

            // Mail transport driver
            'transport' => 'postmark',

            // Optional Postmark message stream
            // 'message_stream_id' => null,

            /*
            |--------------------------------------------------------------------------
            | HTTP Client Configuration
            |--------------------------------------------------------------------------
            |
            | Optional client settings.
            |
            */

            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Mailgun Mailer
        |--------------------------------------------------------------------------
        |
        | Sends emails using the Mailgun email service.
        |
        */

        'mailgun' => [

            // Mail transport driver
            'transport' => 'mailgun',

            /*
            |--------------------------------------------------------------------------
            | HTTP Client Configuration
            |--------------------------------------------------------------------------
            |
            | Optional client settings.
            |
            */

            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Sendmail Mailer
        |--------------------------------------------------------------------------
        |
        | Uses the system Sendmail service to send emails.
        |
        */

        'sendmail' => [

            // Mail transport driver
            'transport' => 'sendmail',

            // Sendmail executable path
            'path' => env(
                'MAIL_SENDMAIL_PATH',
                '/usr/sbin/sendmail -bs -i'
            ),
        ],

        /*
        |--------------------------------------------------------------------------
        | Log Mailer
        |--------------------------------------------------------------------------
        |
        | Writes email contents to the log file instead of sending.
        |
        | Useful for local development and testing.
        |
        */

        'log' => [

            // Mail transport driver
            'transport' => 'log',

            // Log channel name
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Array Mailer
        |--------------------------------------------------------------------------
        |
        | Stores sent emails in a PHP array.
        |
        | Mainly used for automated testing.
        |
        */

        'array' => [

            // Mail transport driver
            'transport' => 'array',
        ],

        /*
        |--------------------------------------------------------------------------
        | Failover Mailer
        |--------------------------------------------------------------------------
        |
        | Attempts to send emails using multiple mailers.
        |
        | If the first mailer fails, Laravel automatically
        | tries the next one.
        |
        */

        'failover' => [

            // Mail transport driver
            'transport' => 'failover',

            // Mailers used in failover order
            'mailers' => [
                'smtp',
                'log',
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Round Robin Mailer
        |--------------------------------------------------------------------------
        |
        | Rotates between multiple mailers for load balancing.
        |
        */

        'roundrobin' => [

            // Mail transport driver
            'transport' => 'roundrobin',

            // Mailers used in rotation
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | Default sender information for all outgoing emails.
    |
    | These values are used when no custom sender is specified.
    |
    */

    'from' => [

        // Default sender email address
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),

        // Default sender name
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for Markdown-based email templates.
    |
    | Laravel allows emails to be built using Markdown components.
    |
    */

    'markdown' => [

        /*
        |--------------------------------------------------------------------------
        | Markdown Theme
        |--------------------------------------------------------------------------
        |
        | Defines the default email theme.
        |
        */

        'theme' => 'default',

        /*
        |--------------------------------------------------------------------------
        | Markdown Component Paths
        |--------------------------------------------------------------------------
        |
        | Locations of custom Markdown email components.
        |
        */

        'paths' => [

            // Custom mail component path
            resource_path('views/vendor/mail'),
        ],
    ],

];