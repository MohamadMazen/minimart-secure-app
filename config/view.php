<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Defines the directories where Laravel searches
    | for Blade view template files.
    |
    | Views are responsible for displaying the user interface
    | of your application.
    |
    | Default location:
    | resources/views
    |
    */

    'paths' => [

        // Main views directory
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | Defines the storage location for compiled Blade templates.
    |
    | Laravel compiles Blade views into plain PHP files
    | to improve rendering performance.
    |
    | Default location:
    | storage/framework/views
    |
    */

    'compiled' => env(

        // Custom compiled views path from .env
        'VIEW_COMPILED_PATH',

        // Default compiled views directory
        realpath(storage_path('framework/views'))
    ),

];