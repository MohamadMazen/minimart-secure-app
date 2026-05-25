<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | Defines the default hashing algorithm used by Laravel
    | for securing passwords and other sensitive data.
    |
    | Supported drivers:
    | - bcrypt
    | - argon
    | - argon2id
    |
    | Bcrypt is the default and widely used option.
    |
    */

    'driver' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | Configuration settings for the Bcrypt hashing algorithm.
    |
    | Bcrypt is a secure password hashing method that automatically
    | handles password salting and protection against brute-force attacks.
    |
    */

    'bcrypt' => [

        /*
        |--------------------------------------------------------------------------
        | Hash Rounds
        |--------------------------------------------------------------------------
        |
        | Determines the computational cost of hashing.
        |
        | Higher values:
        | - Increase security
        | - Require more processing time
        |
        | Default value:
        | 12 rounds
        |
        */

        'rounds' => env('BCRYPT_ROUNDS', 12),

        /*
        |--------------------------------------------------------------------------
        | Password Verification
        |--------------------------------------------------------------------------
        |
        | Enables automatic verification of hashed passwords.
        |
        | true  = verify password hashes
        | false = disable verification
        |
        */

        'verify' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Hashing Options
    |--------------------------------------------------------------------------
    |
    | Configuration settings for the Argon hashing algorithm.
    |
    | Argon is a modern password hashing algorithm designed
    | for improved resistance against GPU and hardware attacks.
    |
    */

    'argon' => [

        /*
        |--------------------------------------------------------------------------
        | Memory Cost
        |--------------------------------------------------------------------------
        |
        | Amount of memory used during hashing (in kilobytes).
        |
        | Higher values increase security but use more RAM.
        |
        */

        'memory' => 65536,

        /*
        |--------------------------------------------------------------------------
        | Threads
        |--------------------------------------------------------------------------
        |
        | Number of parallel threads used during hashing.
        |
        | Higher values improve speed on multi-core CPUs.
        |
        */

        'threads' => 1,

        /*
        |--------------------------------------------------------------------------
        | Time Cost
        |--------------------------------------------------------------------------
        |
        | Number of iterations the algorithm performs.
        |
        | Higher values increase hashing time and security.
        |
        */

        'time' => 4,

        /*
        |--------------------------------------------------------------------------
        | Password Verification
        |--------------------------------------------------------------------------
        |
        | Enables automatic verification of hashed passwords.
        |
        */

        'verify' => true,
    ],

];