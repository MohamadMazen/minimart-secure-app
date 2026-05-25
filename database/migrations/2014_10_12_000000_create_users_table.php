<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Users Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "users" table in the database.
|
| The users table stores:
| - User account information
| - Authentication details
| - User roles
| - Timestamps
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method creates the users table and its columns.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Users Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure of the users table.
        |
        */

        Schema::create('users', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Primary Key
            |--------------------------------------------------------------------------
            |
            | Auto-incrementing user ID.
            |
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | User Name
            |--------------------------------------------------------------------------
            |
            | Stores the user's full name.
            |
            */

            $table->string('name');

            /*
            |--------------------------------------------------------------------------
            | User Email
            |--------------------------------------------------------------------------
            |
            | Stores the user's email address.
            |
            | unique() ensures no duplicate emails exist.
            |
            */

            $table->string('email')->unique();

            /*
            |--------------------------------------------------------------------------
            | Email Verification Timestamp
            |--------------------------------------------------------------------------
            |
            | Stores the date and time when the user
            | verified their email address.
            |
            | nullable() allows empty values.
            |
            */

            $table->timestamp('email_verified_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | User Password
            |--------------------------------------------------------------------------
            |
            | Stores the hashed user password.
            |
            */

            $table->string('password');

            /*
            |--------------------------------------------------------------------------
            | User Role
            |--------------------------------------------------------------------------
            |
            | Stores the user's role in the system.
            |
            | Default value:
            | user
            |
            | Example roles:
            | - user
            | - admin
            | - moderator
            |
            */

            $table->string('role')->default('user');

            /*
            |--------------------------------------------------------------------------
            | Remember Token
            |--------------------------------------------------------------------------
            |
            | Used for "remember me" authentication functionality.
            |
            */

            $table->rememberToken();

            /*
            |--------------------------------------------------------------------------
            | Timestamps
            |--------------------------------------------------------------------------
            |
            | Automatically adds:
            | - created_at
            | - updated_at
            |
            */

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * This method removes the users table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Users Table
        |--------------------------------------------------------------------------
        |
        | Deletes the users table if it exists.
        |
        */

        Schema::dropIfExists('users');
    }
};