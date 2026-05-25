<?php

// Import Laravel Str helper class
use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | Defines the default cache driver used by the application.
    |
    | Laravel will use this cache store whenever a specific
    | cache store is not explicitly provided.
    |
    | Example .env values:
    | CACHE_DRIVER=file
    | CACHE_DRIVER=redis
    |
    */

    'default' => env('CACHE_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may configure all cache stores for your application.
    |
    | A cache store is responsible for storing cached data.
    | Multiple stores can be defined for different purposes.
    |
    | Supported drivers:
    | - apc
    | - array
    | - database
    | - file
    | - memcached
    | - redis
    | - dynamodb
    | - octane
    | - null
    |
    */

    'stores' => [

        /*
        |--------------------------------------------------------------------------
        | APC Cache Store
        |--------------------------------------------------------------------------
        |
        | APCu memory cache store.
        | Stores cache data in shared memory.
        |
        */

        'apc' => [

            // Cache driver type
            'driver' => 'apc',
        ],

        /*
        |--------------------------------------------------------------------------
        | Array Cache Store
        |--------------------------------------------------------------------------
        |
        | Stores cache data in a PHP array during the current request.
        | Data is lost after the request ends.
        |
        | Useful for testing purposes.
        |
        */

        'array' => [

            // Cache driver type
            'driver' => 'array',

            // Disable serialization
            'serialize' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Database Cache Store
        |--------------------------------------------------------------------------
        |
        | Stores cached data inside a database table.
        |
        */

        'database' => [

            // Cache driver type
            'driver' => 'database',

            // Database table used for caching
            'table' => 'cache',

            // Database connection name
            'connection' => null,

            // Lock connection for atomic locks
            'lock_connection' => null,
        ],

        /*
        |--------------------------------------------------------------------------
        | File Cache Store
        |--------------------------------------------------------------------------
        |
        | Stores cached data as files on disk.
        |
        | Default cache method for many Laravel applications.
        |
        */

        'file' => [

            // Cache driver type
            'driver' => 'file',

            // Cache storage path
            'path' => storage_path('framework/cache/data'),

            // Lock file storage path
            'lock_path' => storage_path('framework/cache/data'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Memcached Cache Store
        |--------------------------------------------------------------------------
        |
        | Uses Memcached server for high-performance caching.
        |
        */

        'memcached' => [

            // Cache driver type
            'driver' => 'memcached',

            // Persistent connection ID
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),

            /*
            |--------------------------------------------------------------------------
            | SASL Authentication
            |--------------------------------------------------------------------------
            |
            | Username and password for Memcached authentication.
            |
            */

            'sasl' => [

                // Memcached username
                env('MEMCACHED_USERNAME'),

                // Memcached password
                env('MEMCACHED_PASSWORD'),
            ],

            /*
            |--------------------------------------------------------------------------
            | Memcached Options
            |--------------------------------------------------------------------------
            |
            | Additional Memcached configuration options.
            |
            */

            'options' => [

                // Example:
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],

            /*
            |--------------------------------------------------------------------------
            | Memcached Servers
            |--------------------------------------------------------------------------
            |
            | List of Memcached servers used by the application.
            |
            */

            'servers' => [
                [

                    // Memcached server host
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),

                    // Memcached server port
                    'port' => env('MEMCACHED_PORT', 11211),

                    // Server weight for load balancing
                    'weight' => 100,
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Redis Cache Store
        |--------------------------------------------------------------------------
        |
        | Uses Redis in-memory database for caching.
        |
        | Commonly used in production for fast performance.
        |
        */

        'redis' => [

            // Cache driver type
            'driver' => 'redis',

            // Redis cache connection
            'connection' => 'cache',

            // Redis lock connection
            'lock_connection' => 'default',
        ],

        /*
        |--------------------------------------------------------------------------
        | DynamoDB Cache Store
        |--------------------------------------------------------------------------
        |
        | Uses Amazon DynamoDB as a distributed cache store.
        |
        */

        'dynamodb' => [

            // Cache driver type
            'driver' => 'dynamodb',

            // AWS access key
            'key' => env('AWS_ACCESS_KEY_ID'),

            // AWS secret key
            'secret' => env('AWS_SECRET_ACCESS_KEY'),

            // AWS region
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),

            // DynamoDB cache table name
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),

            // Optional custom DynamoDB endpoint
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Octane Cache Store
        |--------------------------------------------------------------------------
        |
        | Cache driver used with Laravel Octane
        | for high-performance applications.
        |
        */

        'octane' => [

            // Cache driver type
            'driver' => 'octane',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix added to all cache keys.
    |
    | Helps prevent cache collisions when multiple applications
    | share the same cache server.
    |
    */

    'prefix' => env(
        'CACHE_PREFIX',
        Str::slug(env('APP_NAME', 'laravel'), '_') . '_cache_'
    ),

];