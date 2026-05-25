<?php

// Import Laravel string helper class
use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Session Driver
    |--------------------------------------------------------------------------
    |
    | Defines the default session storage driver used by Laravel.
    |
    | Sessions store user data between requests such as:
    | - Login information
    | - Flash messages
    | - Shopping cart data
    |
    | Supported drivers:
    | - file
    | - cookie
    | - database
    | - apc
    | - memcached
    | - redis
    | - dynamodb
    | - array
    |
    */

    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Session Lifetime
    |--------------------------------------------------------------------------
    |
    | Defines how long sessions remain active while idle.
    |
    | Value is measured in minutes.
    |
    | Example:
    | 120 = 2 hours
    |
    */

    'lifetime' => env('SESSION_LIFETIME', 120),

    /*
    |--------------------------------------------------------------------------
    | Expire On Browser Close
    |--------------------------------------------------------------------------
    |
    | true  = session expires when browser closes
    | false = session remains until lifetime expires
    |
    */

    'expire_on_close' => false,

    /*
    |--------------------------------------------------------------------------
    | Session Encryption
    |--------------------------------------------------------------------------
    |
    | Encrypts all session data before storing it.
    |
    | Laravel automatically handles encryption and decryption.
    |
    */

    'encrypt' => false,

    /*
    |--------------------------------------------------------------------------
    | Session File Location
    |--------------------------------------------------------------------------
    |
    | Storage location for file-based sessions.
    |
    | Only used when SESSION_DRIVER=file
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Connection
    |--------------------------------------------------------------------------
    |
    | Defines the database connection used for database
    | or Redis session drivers.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Table
    |--------------------------------------------------------------------------
    |
    | Database table used to store session records.
    |
    | Only used when SESSION_DRIVER=database
    |
    */

    'table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Session Cache Store
    |--------------------------------------------------------------------------
    |
    | Defines the cache store used by cache-based
    | session drivers.
    |
    | Affects drivers:
    | - apc
    | - dynamodb
    | - memcached
    | - redis
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Session Sweeping Lottery
    |--------------------------------------------------------------------------
    |
    | Controls how often expired sessions are cleaned up.
    |
    | [2, 100] means:
    | - 2% chance on each request
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    |
    | Defines the name of the session cookie stored
    | in the user's browser.
    |
    */

    'cookie' => env(

        // Custom cookie name
        'SESSION_COOKIE',

        // Default generated cookie name
        Str::slug(env('APP_NAME', 'laravel'), '_') . '_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path
    |--------------------------------------------------------------------------
    |
    | Defines the URL path where the session cookie
    | is available.
    |
    | "/" means the cookie is available across
    | the entire application.
    |
    */

    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Domain
    |--------------------------------------------------------------------------
    |
    | Defines which domain can access the session cookie.
    |
    | Example:
    | .example.com
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | HTTPS Only Cookies
    |--------------------------------------------------------------------------
    |
    | When enabled, cookies are only transmitted
    | over secure HTTPS connections.
    |
    | Recommended for production environments.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Access Only
    |--------------------------------------------------------------------------
    |
    | Prevents JavaScript from accessing session cookies.
    |
    | Improves security against XSS attacks.
    |
    */

    'http_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | Controls how cookies behave during cross-site requests.
    |
    | Helps protect against CSRF attacks.
    |
    | Supported values:
    | - lax
    | - strict
    | - none
    | - null
    |
    */

    'same_site' => 'lax',

    /*
    |--------------------------------------------------------------------------
    | Partitioned Cookies
    |--------------------------------------------------------------------------
    |
    | Enables partitioned cookies for cross-site contexts.
    |
    | Requirements:
    | - secure = true
    | - same_site = "none"
    |
    | Useful for embedded third-party applications.
    |
    */

    'partitioned' => false,

];