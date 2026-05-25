<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Personal Access Tokens Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "personal_access_tokens" table.
|
| The table is commonly used by Laravel Sanctum
| to manage API authentication tokens.
|
| These tokens allow users or applications to:
| - Access APIs
| - Authenticate requests
| - Manage permissions
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the personal_access_tokens table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Personal Access Tokens Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure for storing API access tokens.
        |
        */

        Schema::create('personal_access_tokens', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Primary Key
            |--------------------------------------------------------------------------
            |
            | Auto-incrementing token ID.
            |
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Polymorphic Relationship
            |--------------------------------------------------------------------------
            |
            | Creates:
            | - tokenable_id
            | - tokenable_type
            |
            | Used to associate tokens with different models
            | such as:
            | - User
            | - Admin
            | - Customer
            |
            */

            $table->morphs('tokenable');

            /*
            |--------------------------------------------------------------------------
            | Token Name
            |--------------------------------------------------------------------------
            |
            | Stores a custom name for the token.
            |
            | Example:
            | - Mobile App
            | - API Access
            | - Admin Token
            |
            */

            $table->string('name');

            /*
            |--------------------------------------------------------------------------
            | Token Value
            |--------------------------------------------------------------------------
            |
            | Stores the hashed API token.
            |
            | unique() ensures every token is different.
            |
            | Maximum length:
            | 64 characters
            |
            */

            $table->string('token', 64)->unique();

            /*
            |--------------------------------------------------------------------------
            | Token Abilities / Permissions
            |--------------------------------------------------------------------------
            |
            | Stores token permissions in JSON format.
            |
            | Example:
            | - create
            | - update
            | - delete
            |
            | nullable() allows tokens without specific abilities.
            |
            */

            $table->text('abilities')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Last Used Timestamp
            |--------------------------------------------------------------------------
            |
            | Stores the last time the token was used.
            |
            */

            $table->timestamp('last_used_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Expiration Timestamp
            |--------------------------------------------------------------------------
            |
            | Stores the token expiration date and time.
            |
            | nullable() means the token may never expire.
            |
            */

            $table->timestamp('expires_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Created & Updated Timestamps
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
     * Removes the personal_access_tokens table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Personal Access Tokens Table
        |--------------------------------------------------------------------------
        |
        | Deletes the table if it exists.
        |
        */

        Schema::dropIfExists('personal_access_tokens');
    }
};