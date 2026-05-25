<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | Defines the default broadcasting driver used by Laravel
    | when broadcasting events.
    |
    | Broadcasting allows real-time event communication using:
    | - WebSockets
    | - External services
    | - Logging systems
    |
    | Supported drivers:
    | - pusher
    | - ably
    | - redis
    | - log
    | - null
    |
    | The value is typically set in the .env file:
    | BROADCAST_DRIVER=pusher
    |
    */

    'default' => env('BROADCAST_DRIVER', 'null'),

    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    |
    | Here you define all available broadcasting connections.
    |
    | Each connection contains the configuration required
    | for a specific broadcasting service.
    |
    */

    'connections' => [

        /*
        |--------------------------------------------------------------------------
        | Pusher Connection
        |--------------------------------------------------------------------------
        |
        | Pusher is a hosted WebSocket service for real-time applications.
        |
        | Environment variables used:
        | - PUSHER_APP_KEY
        | - PUSHER_APP_SECRET
        | - PUSHER_APP_ID
        | - PUSHER_APP_CLUSTER
        |
        */

        'pusher' => [

            // Broadcasting driver
            'driver' => 'pusher',

            // Pusher application key
            'key' => env('PUSHER_APP_KEY'),

            // Pusher application secret
            'secret' => env('PUSHER_APP_SECRET'),

            // Pusher application ID
            'app_id' => env('PUSHER_APP_ID'),

            // Additional connection options
            'options' => [

                // Pusher cluster region
                'cluster' => env('PUSHER_APP_CLUSTER'),

                // Pusher API host
                'host' => env('PUSHER_HOST')
                    ?: 'api-' . env('PUSHER_APP_CLUSTER', 'mt1') . '.pusher.com',

                // Connection port
                'port' => env('PUSHER_PORT', 443),

                // Connection scheme (http or https)
                'scheme' => env('PUSHER_SCHEME', 'https'),

                // Enable encrypted connection
                'encrypted' => true,

                // Use TLS if scheme is HTTPS
                'useTLS' => env('PUSHER_SCHEME', 'https') === 'https',
            ],

            /*
            |--------------------------------------------------------------------------
            | HTTP Client Options
            |--------------------------------------------------------------------------
            |
            | Extra Guzzle HTTP client options can be added here.
            |
            | Documentation:
            | https://docs.guzzlephp.org/en/stable/request-options.html
            |
            */

            'client_options' => [
                // Example:
                // 'timeout' => 30,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Ably Connection
        |--------------------------------------------------------------------------
        |
        | Ably provides real-time messaging and broadcasting services.
        |
        */

        'ably' => [

            // Broadcasting driver
            'driver' => 'ably',

            // Ably API key
            'key' => env('ABLY_KEY'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Redis Connection
        |--------------------------------------------------------------------------
        |
        | Redis broadcasting is commonly used with Laravel Echo
        | and WebSocket servers.
        |
        */

        'redis' => [

            // Broadcasting driver
            'driver' => 'redis',

            // Redis connection name
            'connection' => 'default',
        ],

        /*
        |--------------------------------------------------------------------------
        | Log Connection
        |--------------------------------------------------------------------------
        |
        | Broadcast events are written to the application logs
        | instead of being sent to external services.
        |
        | Useful for testing and debugging.
        |
        */

        'log' => [

            // Broadcasting driver
            'driver' => 'log',
        ],

        /*
        |--------------------------------------------------------------------------
        | Null Connection
        |--------------------------------------------------------------------------
        |
        | Disables broadcasting completely.
        |
        | Useful when real-time broadcasting is not needed.
        |
        */

        'null' => [

            // Broadcasting driver
            'driver' => 'null',
        ],

    ],

];