<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection Name
    |--------------------------------------------------------------------------
    |
    | Defines the default queue connection used by Laravel.
    |
    | Queues allow time-consuming tasks to run in the background,
    | improving application performance and response time.
    |
    | Example tasks:
    | - Sending emails
    | - Processing uploads
    | - Notifications
    | - Reports generation
    |
    | Example .env:
    | QUEUE_CONNECTION=redis
    |
    */

    'default' => env('QUEUE_CONNECTION', 'sync'),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure all queue back-end connections.
    |
    | Supported drivers:
    | - sync
    | - database
    | - beanstalkd
    | - sqs
    | - redis
    | - null
    |
    */

    'connections' => [

        /*
        |--------------------------------------------------------------------------
        | Sync Queue Connection
        |--------------------------------------------------------------------------
        |
        | Executes jobs immediately without queueing.
        |
        | Useful for local development and testing.
        |
        */

        'sync' => [

            // Queue driver type
            'driver' => 'sync',
        ],

        /*
        |--------------------------------------------------------------------------
        | Database Queue Connection
        |--------------------------------------------------------------------------
        |
        | Stores queued jobs inside a database table.
        |
        */

        'database' => [

            // Queue driver type
            'driver' => 'database',

            // Database table storing jobs
            'table' => 'jobs',

            // Default queue name
            'queue' => 'default',

            // Seconds before retrying failed jobs
            'retry_after' => 90,

            // Dispatch jobs only after DB commit
            'after_commit' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Beanstalkd Queue Connection
        |--------------------------------------------------------------------------
        |
        | Uses the Beanstalkd queue server.
        |
        */

        'beanstalkd' => [

            // Queue driver type
            'driver' => 'beanstalkd',

            // Beanstalkd server host
            'host' => 'localhost',

            // Queue name
            'queue' => 'default',

            // Seconds before retrying failed jobs
            'retry_after' => 90,

            // Blocking timeout duration
            'block_for' => 0,

            // Dispatch jobs only after DB commit
            'after_commit' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Amazon SQS Queue Connection
        |--------------------------------------------------------------------------
        |
        | Uses Amazon Simple Queue Service (SQS).
        |
        */

        'sqs' => [

            // Queue driver type
            'driver' => 'sqs',

            // AWS access key
            'key' => env('AWS_ACCESS_KEY_ID'),

            // AWS secret access key
            'secret' => env('AWS_SECRET_ACCESS_KEY'),

            // SQS queue URL prefix
            'prefix' => env(
                'SQS_PREFIX',
                'https://sqs.us-east-1.amazonaws.com/your-account-id'
            ),

            // Queue name
            'queue' => env('SQS_QUEUE', 'default'),

            // Optional queue suffix
            'suffix' => env('SQS_SUFFIX'),

            // AWS region
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),

            // Dispatch jobs only after DB commit
            'after_commit' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Redis Queue Connection
        |--------------------------------------------------------------------------
        |
        | Uses Redis for high-performance queue processing.
        |
        | Commonly used in production environments.
        |
        */

        'redis' => [

            // Queue driver type
            'driver' => 'redis',

            // Redis connection name
            'connection' => 'default',

            // Queue name
            'queue' => env('REDIS_QUEUE', 'default'),

            // Seconds before retrying failed jobs
            'retry_after' => 90,

            // Blocking timeout duration
            'block_for' => null,

            // Dispatch jobs only after DB commit
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Job Batching
    |--------------------------------------------------------------------------
    |
    | Configuration for Laravel job batching feature.
    |
    | Job batching allows multiple queue jobs to be grouped
    | and monitored together.
    |
    */

    'batching' => [

        // Database connection used for batching
        'database' => env('DB_CONNECTION', 'mysql'),

        // Table storing batch information
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | Configuration for storing failed queue jobs.
    |
    | Failed jobs can later be reviewed or retried.
    |
    */

    'failed' => [

        // Failed job storage driver
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),

        // Database connection used for failed jobs
        'database' => env('DB_CONNECTION', 'mysql'),

        // Table storing failed jobs
        'table' => 'failed_jobs',
    ],

];