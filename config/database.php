<?php

// Import Laravel Str helper class
use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Defines the default database connection used by Laravel.
    |
    | The connection name should match one of the connections
    | defined in the "connections" section below.
    |
    | Example .env:
    | DB_CONNECTION=mysql
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure all database connections for your application.
    |
    | Laravel supports multiple database systems such as:
    | - SQLite
    | - MySQL
    | - PostgreSQL
    | - SQL Server
    |
    | All database operations use PHP PDO drivers.
    | Make sure the required PDO extension is installed.
    |
    */

    'connections' => [

        /*
        |--------------------------------------------------------------------------
        | SQLite Connection
        |--------------------------------------------------------------------------
        |
        | SQLite is a lightweight file-based database.
        | Commonly used for local development and testing.
        |
        */

        'sqlite' => [

            // Database driver
            'driver' => 'sqlite',

            // Database connection URL
            'url' => env('DATABASE_URL'),

            // SQLite database file path
            'database' => env(
                'DB_DATABASE',
                database_path('database.sqlite')
            ),

            // Table prefix
            'prefix' => '',

            // Enable foreign key constraints
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        /*
        |--------------------------------------------------------------------------
        | MySQL Connection
        |--------------------------------------------------------------------------
        |
        | Configuration for MySQL or MariaDB databases.
        |
        */

        'mysql' => [

            // Database driver
            'driver' => 'mysql',

            // Database connection URL
            'url' => env('DATABASE_URL'),

            // Database host address
            'host' => env('DB_HOST', '127.0.0.1'),

            // Database port
            'port' => env('DB_PORT', '3306'),

            // Database name
            'database' => env('DB_DATABASE', 'forge'),

            // Database username
            'username' => env('DB_USERNAME', 'forge'),

            // Database password
            'password' => env('DB_PASSWORD', ''),

            // Unix socket path
            'unix_socket' => env('DB_SOCKET', ''),

            // Character encoding
            'charset' => 'utf8mb4',

            // Database collation
            'collation' => 'utf8mb4_unicode_ci',

            // Table prefix
            'prefix' => '',

            // Enable index prefixes
            'prefix_indexes' => true,

            // Enable strict SQL mode
            'strict' => true,

            // Storage engine
            'engine' => null,

            /*
            |--------------------------------------------------------------------------
            | PDO Options
            |--------------------------------------------------------------------------
            |
            | Additional PDO settings for MySQL connection.
            |
            */

            'options' => extension_loaded('pdo_mysql')
                ? array_filter([

                    // SSL certificate authority
                    PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),

                ])
                : [],
        ],

        /*
        |--------------------------------------------------------------------------
        | PostgreSQL Connection
        |--------------------------------------------------------------------------
        |
        | Configuration for PostgreSQL databases.
        |
        */

        'pgsql' => [

            // Database driver
            'driver' => 'pgsql',

            // Database connection URL
            'url' => env('DATABASE_URL'),

            // Database host
            'host' => env('DB_HOST', '127.0.0.1'),

            // Database port
            'port' => env('DB_PORT', '5432'),

            // Database name
            'database' => env('DB_DATABASE', 'forge'),

            // Database username
            'username' => env('DB_USERNAME', 'forge'),

            // Database password
            'password' => env('DB_PASSWORD', ''),

            // Character encoding
            'charset' => 'utf8',

            // Table prefix
            'prefix' => '',

            // Enable index prefixes
            'prefix_indexes' => true,

            // Default schema search path
            'search_path' => 'public',

            // SSL connection mode
            'sslmode' => 'prefer',
        ],

        /*
        |--------------------------------------------------------------------------
        | SQL Server Connection
        |--------------------------------------------------------------------------
        |
        | Configuration for Microsoft SQL Server databases.
        |
        */

        'sqlsrv' => [

            // Database driver
            'driver' => 'sqlsrv',

            // Database connection URL
            'url' => env('DATABASE_URL'),

            // Database host
            'host' => env('DB_HOST', 'localhost'),

            // Database port
            'port' => env('DB_PORT', '1433'),

            // Database name
            'database' => env('DB_DATABASE', 'forge'),

            // Database username
            'username' => env('DB_USERNAME', 'forge'),

            // Database password
            'password' => env('DB_PASSWORD', ''),

            // Character encoding
            'charset' => 'utf8',

            // Table prefix
            'prefix' => '',

            // Enable index prefixes
            'prefix_indexes' => true,

            /*
            |--------------------------------------------------------------------------
            | Optional Encryption Settings
            |--------------------------------------------------------------------------
            |
            | Uncomment to enable encrypted SQL Server connections.
            |
            */

            // 'encrypt' => env('DB_ENCRYPT', 'yes'),

            // 'trust_server_certificate' =>
            //     env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table stores records of all executed database migrations.
    |
    | Laravel uses this table to determine which migrations
    | have already been run.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is a fast in-memory key-value data store.
    |
    | Laravel uses Redis for:
    | - caching
    | - queues
    | - sessions
    | - broadcasting
    |
    */

    'redis' => [

        /*
        |--------------------------------------------------------------------------
        | Redis Client
        |--------------------------------------------------------------------------
        |
        | Defines which Redis client library Laravel should use.
        |
        | Supported:
        | - phpredis
        | - predis
        |
        */

        'client' => env('REDIS_CLIENT', 'phpredis'),

        /*
        |--------------------------------------------------------------------------
        | Redis Options
        |--------------------------------------------------------------------------
        |
        | Additional Redis configuration options.
        |
        */

        'options' => [

            // Redis cluster mode
            'cluster' => env('REDIS_CLUSTER', 'redis'),

            // Prefix added to Redis keys
            'prefix' => env(
                'REDIS_PREFIX',
                Str::slug(env('APP_NAME', 'laravel'), '_') . '_database_'
            ),
        ],

        /*
        |--------------------------------------------------------------------------
        | Default Redis Connection
        |--------------------------------------------------------------------------
        |
        | Main Redis database connection.
        |
        */

        'default' => [

            // Redis connection URL
            'url' => env('REDIS_URL'),

            // Redis server host
            'host' => env('REDIS_HOST', '127.0.0.1'),

            // Redis username
            'username' => env('REDIS_USERNAME'),

            // Redis password
            'password' => env('REDIS_PASSWORD'),

            // Redis server port
            'port' => env('REDIS_PORT', '6379'),

            // Redis database number
            'database' => env('REDIS_DB', '0'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Redis Cache Connection
        |--------------------------------------------------------------------------
        |
        | Dedicated Redis connection used for caching.
        |
        */

        'cache' => [

            // Redis connection URL
            'url' => env('REDIS_URL'),

            // Redis server host
            'host' => env('REDIS_HOST', '127.0.0.1'),

            // Redis username
            'username' => env('REDIS_USERNAME'),

            // Redis password
            'password' => env('REDIS_PASSWORD'),

            // Redis server port
            'port' => env('REDIS_PORT', '6379'),

            // Redis cache database number
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];