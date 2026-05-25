<?php

// Import Laravel Facade class
use Illuminate\Support\Facades\Facade;

// Import Laravel Service Provider class
use Illuminate\Support\ServiceProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value defines the name of your application.
    | It is used in notifications, emails, and other places where
    | the application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | Defines the current application environment.
    | Common environments:
    | - local
    | - production
    | - staging
    |
    | This value is usually set in the .env file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When debug mode is enabled, detailed error messages
    | and stack traces will be displayed.
    |
    | Disable this in production for security reasons.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | Base URL of the application.
    | Used by Artisan commands and URL generation.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Asset URL
    |--------------------------------------------------------------------------
    |
    | Optional URL for serving assets such as CSS, JS, and images.
    | Useful when using a CDN.
    |
    */

    'asset_url' => env('ASSET_URL'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Default timezone used by PHP date and time functions.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Application Locale
    |--------------------------------------------------------------------------
    |
    | Default language locale for the application.
    |
    */

    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Fallback Locale
    |--------------------------------------------------------------------------
    |
    | Locale used when the selected locale is unavailable.
    |
    */

    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Faker Locale
    |--------------------------------------------------------------------------
    |
    | Locale used by Faker library for generating fake data
    | in factories and database seeders.
    |
    */

    'faker_locale' => 'en_US',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | Encryption key used by Laravel's encryption services.
    | Must be a secure random 32-character string.
    |
    | Generate using:
    | php artisan key:generate
    |
    */

    'key' => env('APP_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Cipher
    |--------------------------------------------------------------------------
    |
    | Encryption algorithm used by Laravel.
    |
    */

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Configuration
    |--------------------------------------------------------------------------
    |
    | Controls how Laravel handles maintenance mode.
    |
    | Supported drivers:
    | - file
    | - cache
    |
    */

    'maintenance' => [

        // Maintenance mode driver
        'driver' => 'file',

        // Cache store used when driver = cache
        // 'store' => 'redis',
    ],

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | Service providers are automatically loaded on every request.
    | They bootstrap various framework components and services.
    |
    */

    'providers' => ServiceProvider::defaultProviders()->merge([

        /*
         * Package Service Providers
         * Add third-party package providers here
         */

        /*
         * Application Service Providers
         * Core providers for the application
         */

        // Main application service provider
        App\Providers\AppServiceProvider::class,

        // Authentication and authorization services
        App\Providers\AuthServiceProvider::class,

        // Broadcasting services (disabled/commented)
        // App\Providers\BroadcastServiceProvider::class,

        // Event listener and subscriber registration
        App\Providers\EventServiceProvider::class,

        // Route configuration provider
        App\Providers\RouteServiceProvider::class,

    ])->toArray(),

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | Class aliases provide short names for commonly used classes.
    | Laravel loads them lazily for better performance.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([

        // Example custom alias
        // 'Example' => App\Facades\Example::class,

    ])->toArray(),

];