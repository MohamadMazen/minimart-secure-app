<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Defines the default filesystem disk used by Laravel.
    |
    | A "disk" represents a storage location such as:
    | - Local storage
    | - Public storage
    | - Cloud storage (Amazon S3)
    |
    | Example .env:
    | FILESYSTEM_DISK=local
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure all filesystem disks for your application.
    |
    | Supported drivers:
    | - local
    | - ftp
    | - sftp
    | - s3
    |
    | Multiple disks may use the same driver with different settings.
    |
    */

    'disks' => [

        /*
        |--------------------------------------------------------------------------
        | Local Disk
        |--------------------------------------------------------------------------
        |
        | Stores files in the local storage directory:
        | storage/app
        |
        | Files stored here are private by default.
        |
        */

        'local' => [

            // Filesystem driver type
            'driver' => 'local',

            // Root storage directory
            'root' => storage_path('app'),

            // Prevent exceptions from being thrown
            'throw' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Public Disk
        |--------------------------------------------------------------------------
        |
        | Stores publicly accessible files.
        |
        | Files are stored in:
        | storage/app/public
        |
        | Accessible through:
        | public/storage
        |
        | Requires symbolic link:
        | php artisan storage:link
        |
        */

        'public' => [

            // Filesystem driver type
            'driver' => 'local',

            // Public storage root path
            'root' => storage_path('app/public'),

            // Public URL for accessing files
            'url' => env('APP_URL') . '/storage',

            // File visibility setting
            'visibility' => 'public',

            // Prevent exceptions from being thrown
            'throw' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Amazon S3 Disk
        |--------------------------------------------------------------------------
        |
        | Cloud storage configuration using Amazon S3.
        |
        | Can also be used with S3-compatible services such as:
        | - DigitalOcean Spaces
        | - MinIO
        | - Wasabi
        |
        */

        's3' => [

            // Filesystem driver type
            'driver' => 's3',

            // AWS access key
            'key' => env('AWS_ACCESS_KEY_ID'),

            // AWS secret access key
            'secret' => env('AWS_SECRET_ACCESS_KEY'),

            // AWS region
            'region' => env('AWS_DEFAULT_REGION'),

            // S3 bucket name
            'bucket' => env('AWS_BUCKET'),

            // Custom bucket URL
            'url' => env('AWS_URL'),

            // Custom S3 endpoint
            'endpoint' => env('AWS_ENDPOINT'),

            // Enable path-style endpoint format
            'use_path_style_endpoint' => env(
                'AWS_USE_PATH_STYLE_ENDPOINT',
                false
            ),

            // Prevent exceptions from being thrown
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Defines symbolic links created when running:
    |
    | php artisan storage:link
    |
    | This allows files stored in storage/app/public
    | to be accessible from the public directory.
    |
    */

    'links' => [

        // public/storage -> storage/app/public
        public_path('storage') => storage_path('app/public'),
    ],

];