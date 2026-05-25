<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Password Reset Tokens Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "password_reset_tokens" table.
|
| The table is used to store password reset tokens
| for users who request password recovery.
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the password_reset_tokens table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Password Reset Tokens Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure of the table used
        | for password reset functionality.
        |
        */

        Schema::create('password_reset_tokens', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Email Address
            |--------------------------------------------------------------------------
            |
            | Stores the user's email address.
            |
            | primary() ensures:
            | - Each email is unique
            | - Fast lookups during password reset
            |
            */

            $table->string('email')->primary();

            /*
            |--------------------------------------------------------------------------
            | Reset Token
            |--------------------------------------------------------------------------
            |
            | Stores the password reset token.
            |
            | The token is used to verify password
            | reset requests securely.
            |
            */

            $table->string('token');

            /*
            |--------------------------------------------------------------------------
            | Created At Timestamp
            |--------------------------------------------------------------------------
            |
            | Stores the date and time the reset token
            | was generated.
            |
            | nullable() allows empty values.
            |
            */

            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the password_reset_tokens table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Password Reset Tokens Table
        |--------------------------------------------------------------------------
        |
        | Deletes the table if it exists.
        |
        */

        Schema::dropIfExists('password_reset_tokens');
    }
};