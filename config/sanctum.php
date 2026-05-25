<?php

// Import Laravel Sanctum class
use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    |
    | Defines the domains that should receive stateful API
    | authentication cookies.
    |
    | These domains are typically frontend applications
    | such as:
    | - Vue.js SPA
    | - React SPA
    | - Local development servers
    |
    | Requests from these domains will use session-based
    | authentication instead of API tokens.
    |
    */

    'stateful' => explode(',', env(
        'SANCTUM_STATEFUL_DOMAINS',
        sprintf(
            '%s%s',

            // Default local development domains
            'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',

            // Current application URL with port
            Sanctum::currentApplicationUrlWithPort()
        )
    )),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Guards
    |--------------------------------------------------------------------------
    |
    | Defines the authentication guards checked by Sanctum.
    |
    | If none of these guards authenticate the request,
    | Sanctum will attempt bearer token authentication.
    |
    */

    'guard' => [

        // Default authentication guard
        'web'
    ],

    /*
    |--------------------------------------------------------------------------
    | Expiration Minutes
    |--------------------------------------------------------------------------
    |
    | Defines how long API tokens remain valid.
    |
    | null = tokens never expire automatically
    |
    | Example:
    | 60 = token expires after 60 minutes
    |
    | Note:
    | First-party session authentication is not affected.
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Token Prefix
    |--------------------------------------------------------------------------
    |
    | Adds a prefix to generated API tokens.
    |
    | This improves security scanning and helps identify
    | accidentally exposed tokens in repositories.
    |
    | Example:
    | SANCTUM_TOKEN_PREFIX=sanctum_
    |
    | Learn more:
    | https://docs.github.com/en/code-security/secret-scanning/about-secret-scanning
    |
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware used during Sanctum authentication processing.
    |
    | These middleware handle:
    | - Session authentication
    | - Cookie encryption
    | - CSRF protection
    |
    */

    'middleware' => [

        /*
        |--------------------------------------------------------------------------
        | Authenticate Session Middleware
        |--------------------------------------------------------------------------
        |
        | Ensures authenticated user sessions remain valid.
        |
        */

        'authenticate_session' =>
            Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,

        /*
        |--------------------------------------------------------------------------
        | Encrypt Cookies Middleware
        |--------------------------------------------------------------------------
        |
        | Encrypts cookies before storing them in the browser.
        |
        */

        'encrypt_cookies' =>
            App\Http\Middleware\EncryptCookies::class,

        /*
        |--------------------------------------------------------------------------
        | Verify CSRF Token Middleware
        |--------------------------------------------------------------------------
        |
        | Protects the application against Cross-Site Request Forgery attacks.
        |
        */

        'verify_csrf_token' =>
            App\Http\Middleware\VerifyCsrfToken::class,
    ],

];