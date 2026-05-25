<?php

namespace Database\Seeders;

// Import Laravel Seeder class
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

/*
|--------------------------------------------------------------------------
| Database Seeder
|--------------------------------------------------------------------------
|
| This is the main database seeder class.
|
| The DatabaseSeeder is responsible for calling
| other seeders or generating sample data for
| the application database.
|
| Common uses:
| - Insert dummy data
| - Create admin accounts
| - Populate testing records
| - Prepare development databases
|
*/

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * This method runs all database seed operations.
     *
     * @return void
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Generate Multiple Fake Users
        |--------------------------------------------------------------------------
        |
        | Creates 10 fake users using the User Factory.
        |
        | Uncomment the line below to enable.
        |
        */

        // \App\Models\User::factory(10)->create();

        /*
        |--------------------------------------------------------------------------
        | Create Single Test User
        |--------------------------------------------------------------------------
        |
        | Creates one specific user for testing purposes.
        |
        | Useful for:
        | - Login testing
        | - Development
        | - Admin account setup
        |
        | Uncomment the code below to enable.
        |
        */

        // \App\Models\User::factory()->create([
        //
        //     // Test user name
        //     'name' => 'Test User',
        //
        //     // Test user email
        //     'email' => 'test@example.com',
        // ]);
    }
}