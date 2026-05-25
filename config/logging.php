<?php

// Import Monolog handlers and processors
use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | Defines the default logging channel used by Laravel.
    |
    | The selected channel must exist in the "channels" array below.
    |
    | Example .env:
    | LOG_CHANNEL=stack
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | Configuration for logging deprecated PHP features
    | and deprecated library warnings.
    |
    | Helps developers prepare applications for future updates.
    |
    */

    'deprecations' => [

        // Log channel for deprecation warnings
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),

        // Include stack trace information
        'trace' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure all logging channels used
    | by your application.
    |
    | Laravel uses the Monolog library internally.
    |
    | Available drivers:
    | - single
    | - daily
    | - slack
    | - syslog
    | - errorlog
    | - monolog
    | - custom
    | - stack
    |
    */

    'channels' => [

        /*
        |--------------------------------------------------------------------------
        | Stack Channel
        |--------------------------------------------------------------------------
        |
        | Combines multiple log channels into one.
        |
        */

        'stack' => [

            // Logging driver type
            'driver' => 'stack',

            // Channels included in the stack
            'channels' => ['single'],

            // Ignore exceptions from child channels
            'ignore_exceptions' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Single File Log Channel
        |--------------------------------------------------------------------------
        |
        | Stores all logs in a single log file.
        |
        */

        'single' => [

            // Logging driver type
            'driver' => 'single',

            // Log file path
            'path' => storage_path('logs/laravel.log'),

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Replace placeholders in log messages
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Daily Log Channel
        |--------------------------------------------------------------------------
        |
        | Creates a new log file every day.
        |
        */

        'daily' => [

            // Logging driver type
            'driver' => 'daily',

            // Log file path
            'path' => storage_path('logs/laravel.log'),

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Number of days to retain logs
            'days' => 14,

            // Replace placeholders in log messages
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Slack Log Channel
        |--------------------------------------------------------------------------
        |
        | Sends critical log messages to Slack.
        |
        | Useful for production monitoring and alerts.
        |
        */

        'slack' => [

            // Logging driver type
            'driver' => 'slack',

            // Slack webhook URL
            'url' => env('LOG_SLACK_WEBHOOK_URL'),

            // Username displayed in Slack
            'username' => 'Laravel Log',

            // Emoji icon used in Slack messages
            'emoji' => ':boom:',

            // Minimum log level
            'level' => env('LOG_LEVEL', 'critical'),

            // Replace placeholders in log messages
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Papertrail Log Channel
        |--------------------------------------------------------------------------
        |
        | Sends logs to the Papertrail logging service.
        |
        */

        'papertrail' => [

            // Logging driver type
            'driver' => 'monolog',

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Monolog handler class
            'handler' => env(
                'LOG_PAPERTRAIL_HANDLER',
                SyslogUdpHandler::class
            ),

            /*
            |--------------------------------------------------------------------------
            | Handler Configuration
            |--------------------------------------------------------------------------
            |
            | Settings used by the Papertrail handler.
            |
            */

            'handler_with' => [

                // Papertrail server host
                'host' => env('PAPERTRAIL_URL'),

                // Papertrail server port
                'port' => env('PAPERTRAIL_PORT'),

                // TLS connection string
                'connectionString' =>
                    'tls://' .
                    env('PAPERTRAIL_URL') .
                    ':' .
                    env('PAPERTRAIL_PORT'),
            ],

            // Log processors
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
        |--------------------------------------------------------------------------
        | STDERR Log Channel
        |--------------------------------------------------------------------------
        |
        | Writes logs to the PHP standard error output.
        |
        | Commonly used in Docker containers and cloud environments.
        |
        */

        'stderr' => [

            // Logging driver type
            'driver' => 'monolog',

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Monolog stream handler
            'handler' => StreamHandler::class,

            // Optional custom formatter
            'formatter' => env('LOG_STDERR_FORMATTER'),

            /*
            |--------------------------------------------------------------------------
            | Stream Configuration
            |--------------------------------------------------------------------------
            |
            | Defines the output stream.
            |
            */

            'with' => [

                // Standard error stream
                'stream' => 'php://stderr',
            ],

            // Log processors
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
        |--------------------------------------------------------------------------
        | Syslog Channel
        |--------------------------------------------------------------------------
        |
        | Sends logs to the system logger service.
        |
        */

        'syslog' => [

            // Logging driver type
            'driver' => 'syslog',

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Syslog facility
            'facility' => LOG_USER,

            // Replace placeholders in log messages
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Error Log Channel
        |--------------------------------------------------------------------------
        |
        | Writes logs to PHP's internal error log system.
        |
        */

        'errorlog' => [

            // Logging driver type
            'driver' => 'errorlog',

            // Minimum log level
            'level' => env('LOG_LEVEL', 'debug'),

            // Replace placeholders in log messages
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Null Log Channel
        |--------------------------------------------------------------------------
        |
        | Discards all log messages.
        |
        | Useful when logging should be disabled.
        |
        */

        'null' => [

            // Logging driver type
            'driver' => 'monolog',

            // Null handler class
            'handler' => NullHandler::class,
        ],

        /*
        |--------------------------------------------------------------------------
        | Emergency Log Channel
        |--------------------------------------------------------------------------
        |
        | Fallback log file used when other logging channels fail.
        |
        */

        'emergency' => [

            // Emergency log file path
            'path' => storage_path('logs/laravel.log'),
        ],
    ],

];