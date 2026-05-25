<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Failed Jobs Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "failed_jobs" table.
|
| The table stores information about queue jobs
| that failed during execution.
|
| Failed jobs can later be:
| - Reviewed
| - Debugged
| - Retried
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the failed_jobs table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Failed Jobs Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure for storing failed queue jobs.
        |
        */

        Schema::create('failed_jobs', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Primary Key
            |--------------------------------------------------------------------------
            |
            | Auto-incrementing ID for each failed job.
            |
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Job UUID
            |--------------------------------------------------------------------------
            |
            | Stores a unique identifier for the failed job.
            |
            | unique() ensures no duplicate UUID values exist.
            |
            */

            $table->string('uuid')->unique();

            /*
            |--------------------------------------------------------------------------
            | Queue Connection
            |--------------------------------------------------------------------------
            |
            | Stores the queue connection name used
            | when the job was processed.
            |
            | Example:
            | - redis
            | - database
            | - sqs
            |
            */

            $table->text('connection');

            /*
            |--------------------------------------------------------------------------
            | Queue Name
            |--------------------------------------------------------------------------
            |
            | Stores the queue name where the job was placed.
            |
            */

            $table->text('queue');

            /*
            |--------------------------------------------------------------------------
            | Job Payload
            |--------------------------------------------------------------------------
            |
            | Stores the serialized job data.
            |
            | Contains:
            | - Job class
            | - Parameters
            | - Metadata
            |
            */

            $table->longText('payload');

            /*
            |--------------------------------------------------------------------------
            | Exception Details
            |--------------------------------------------------------------------------
            |
            | Stores the error or exception message
            | generated when the job failed.
            |
            | Useful for debugging.
            |
            */

            $table->longText('exception');

            /*
            |--------------------------------------------------------------------------
            | Failed Timestamp
            |--------------------------------------------------------------------------
            |
            | Stores the date and time when the job failed.
            |
            | useCurrent() automatically uses the current timestamp.
            |
            */

            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the failed_jobs table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Failed Jobs Table
        |--------------------------------------------------------------------------
        |
        | Deletes the failed_jobs table if it exists.
        |
        */

        Schema::dropIfExists('failed_jobs');
    }
};