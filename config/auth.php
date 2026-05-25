<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This section defines the default authentication settings
    | used by the application.
    |
    | guard:
    |   Determines the default authentication guard.
    |
    | passwords:
    |   Defines the default password reset configuration.
    |
    */

    'defaults' => [

        // Default authentication guard
        'guard' => 'web',

        // Default password reset option
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Authentication guards define how users are authenticated
    | for each request.
    |
    | Common drivers:
    | - session  -> for web applications
    | - token    -> for API authentication
    |
    | Each guard uses a provider to retrieve user data.
    |
    */

    'guards' => [

        // Web authentication guard
        'web' => [

            // Uses session-based authentication
            'driver' => 'session',

            // Uses the "users" provider
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | User providers define how users are retrieved from storage.
    |
    | Supported drivers:
    | - eloquent -> Uses Laravel Eloquent ORM
    | - database -> Uses query builder directly
    |
    | You can create multiple providers for different user types.
    |
    */

    'providers' => [

        // Eloquent user provider
        'users' => [

            // Uses Eloquent ORM
            'driver' => 'eloquent',

            // User model class
            'model' => App\Models\User::class,
        ],

        /*
        |--------------------------------------------------------------------------
        | Alternative Database Provider
        |--------------------------------------------------------------------------
        |
        | Uncomment this section if you want to use the database
        | query builder instead of Eloquent ORM.
        |
        */

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for password reset functionality.
    |
    | provider:
    |   Determines which user provider is used.
    |
    | table:
    |   Database table storing reset tokens.
    |
    | expire:
    |   Token validity duration in minutes.
    |
    | throttle:
    |   Time in seconds before another token can be generated.
    |
    */

    'passwords' => [

        // Password reset configuration for users
        'users' => [

            // User provider used for password reset
            'provider' => 'users',

            // Table storing reset tokens
            'table' => 'password_reset_tokens',

            // Token expiration time (minutes)
            'expire' => 60,

            // Token generation cooldown (seconds)
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Defines how long (in seconds) password confirmation
    | remains valid before the user must re-enter password.
    |
    | Default:
    | 10800 seconds = 3 hours
    |
    */

    'password_timeout' => 10800,

];