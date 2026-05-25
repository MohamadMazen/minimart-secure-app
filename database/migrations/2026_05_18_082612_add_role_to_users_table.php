<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for modifying table structure
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Add Role Column To Users Table Migration
|--------------------------------------------------------------------------
|
| This migration adds a "role" column to the existing users table.
|
| The role column is used for authorization and access control.
|
| Example roles:
| - user
| - admin
| - moderator
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds the role column to the users table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Modify Users Table
        |--------------------------------------------------------------------------
        |
        | Adds a new column named "role".
        |
        */

        Schema::table('users', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | User Role Column
            |--------------------------------------------------------------------------
            |
            | Stores the user's role in the system.
            |
            | Default value:
            | user
            |
            | after('email'):
            | Places the role column after the email column.
            |
            */

            $table->string('role')
                ->default('user')
                ->after('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the role column from the users table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Remove Role Column
        |--------------------------------------------------------------------------
        |
        | Deletes the role column from the users table.
        |
        */

        Schema::table('users', function (Blueprint $table) {

            // Drop the role column
            $table->dropColumn('role');
        });
    }
};