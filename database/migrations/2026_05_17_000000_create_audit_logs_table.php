<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Audit Logs Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "audit_logs" table.
|
| The table is used for:
| - Security logging
| - Activity tracking
| - Monitoring user actions
| - Incident investigation
|
| This supports OWASP ASVS V7:
| Logging & Monitoring requirements.
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the audit_logs table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Audit Logs Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure for storing audit trail records.
        |
        */

        Schema::create('audit_logs', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Primary Key
            |--------------------------------------------------------------------------
            |
            | Auto-incrementing audit log ID.
            |
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | User ID
            |--------------------------------------------------------------------------
            |
            | Stores the ID of the user who performed
            | the activity.
            |
            | nullable() allows logs for guest users
            | or unauthenticated activities.
            |
            */

            $table->unsignedBigInteger('user_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Activity Type
            |--------------------------------------------------------------------------
            |
            | Stores the type of activity performed.
            |
            | Example:
            | - LOGIN_SUCCESS
            | - LOGIN_FAILED
            | - PRODUCT_CREATE
            | - PRODUCT_DELETE
            |
            */

            $table->string('activity');

            /*
            |--------------------------------------------------------------------------
            | Activity Description
            |--------------------------------------------------------------------------
            |
            | Stores detailed information about
            | the activity.
            |
            | Useful for:
            | - Debugging
            | - Auditing
            | - Security investigations
            |
            */

            $table->text('description');

            /*
            |--------------------------------------------------------------------------
            | IP Address
            |--------------------------------------------------------------------------
            |
            | Stores the IP address from which
            | the activity originated.
            |
            | Helps identify suspicious activity.
            |
            */

            $table->string('ip_address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | User Agent
            |--------------------------------------------------------------------------
            |
            | Stores browser and device information.
            |
            | Example:
            | - Chrome on Windows
            | - Firefox on Linux
            | - Safari on iPhone
            |
            */

            $table->string('user_agent')->nullable();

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

            /*
            |--------------------------------------------------------------------------
            | Foreign Key Constraint
            |--------------------------------------------------------------------------
            |
            | Links user_id to the users table.
            |
            | onDelete('cascade'):
            | If a user is deleted, all related audit logs
            | are also automatically deleted.
            |
            */

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the audit_logs table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Audit Logs Table
        |--------------------------------------------------------------------------
        |
        | Deletes the audit_logs table if it exists.
        |
        */

        Schema::dropIfExists('audit_logs');
    }
};