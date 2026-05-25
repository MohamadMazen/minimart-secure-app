<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | CORS (Cross-Origin Resource Sharing) controls how resources
    | on your server can be requested from another domain.
    |
    | This is important for:
    | - APIs
    | - Frontend applications
    | - Mobile apps
    | - External services
    |
    | Example:
    | A React frontend hosted on another domain accessing
    | a Laravel backend API.
    |
    | Learn more:
    | https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Allowed Paths
    |--------------------------------------------------------------------------
    |
    | Defines which routes should use CORS handling.
    |
    | 'api/*'
    |   Applies CORS rules to all API routes.
    |
    | 'sanctum/csrf-cookie'
    |   Used by Laravel Sanctum authentication.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Allowed HTTP Methods
    |--------------------------------------------------------------------------
    |
    | Defines which HTTP methods are allowed for cross-origin requests.
    |
    | '*' allows all methods:
    | - GET
    | - POST
    | - PUT
    | - PATCH
    | - DELETE
    | - OPTIONS
    |
    */

    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    |
    | Specifies which domains are allowed to access your application.
    |
    | '*' allows requests from any origin/domain.
    |
    | Example:
    | ['http://localhost:3000']
    |
    */

    'allowed_origins' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origin Patterns
    |--------------------------------------------------------------------------
    |
    | Allows wildcard pattern matching for origins.
    |
    | Example:
    | ['*.example.com']
    |
    | Empty array means no pattern matching is used.
    |
    */

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed Headers
    |--------------------------------------------------------------------------
    |
    | Specifies which request headers are allowed.
    |
    | '*' allows all headers.
    |
    | Common headers:
    | - Authorization
    | - Content-Type
    | - X-Requested-With
    |
    */

    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Exposed Headers
    |--------------------------------------------------------------------------
    |
    | Response headers accessible by the browser.
    |
    | By default, browsers only expose a limited set of headers.
    |
    | Example:
    | ['X-Custom-Header']
    |
    */

    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Max Age
    |--------------------------------------------------------------------------
    |
    | Determines how long (in seconds) the browser can cache
    | the CORS preflight request response.
    |
    | 0 means no caching.
    |
    */

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Supports Credentials
    |--------------------------------------------------------------------------
    |
    | Indicates whether cookies, authorization headers,
    | or TLS client certificates are allowed in requests.
    |
    | true  = allow credentials
    | false = block credentials
    |
    | Important:
    | If true, allowed_origins cannot use '*'.
    |
    */

    'supports_credentials' => false,

];