<?php

namespace Database\Factories;

// Import Laravel Factory class
use Illuminate\Database\Eloquent\Factories\Factory;

// Import Hash facade for password encryption
use Illuminate\Support\Facades\Hash;

// Import Str helper class
use Illuminate\Support\Str;

/**
 * User Factory Class
 * 
 * This factory generates fake user data for:
 * - Database seeding
 * - Testing
 * - Sample application data
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Cached password instance.
     *
     * Stores a hashed password so it does not need
     * to be re-hashed for every generated user.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * This method returns fake user data used
     * when creating User model instances.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | User Name
            |--------------------------------------------------------------------------
            |
            | Generates a fake full name.
            |
            */

            'name' => fake()->name(),

            /*
            |--------------------------------------------------------------------------
            | User Email
            |--------------------------------------------------------------------------
            |
            | Generates a unique and safe fake email address.
            |
            */

            'email' => fake()->unique()->safeEmail(),

            /*
            |--------------------------------------------------------------------------
            | Email Verification Timestamp
            |--------------------------------------------------------------------------
            |
            | Sets the email as verified using the current timestamp.
            |
            */

            'email_verified_at' => now(),

            /*
            |--------------------------------------------------------------------------
            | User Password
            |--------------------------------------------------------------------------
            |
            | Generates a hashed password.
            |
            | Default password:
            | password
            |
            | The password is hashed only once and reused
            | for better performance during seeding.
            |
            */

            'password' => static::$password ??=
                Hash::make('password'),

            /*
            |--------------------------------------------------------------------------
            | Remember Token
            |--------------------------------------------------------------------------
            |
            | Generates a random token used for
            | "remember me" authentication.
            |
            */

            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user's email address is unverified.
     *
     * This state modifies the default factory data
     * by setting the email verification timestamp to null.
     *
     * @return static
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [

            // Mark email as unverified
            'email_verified_at' => null,
        ]);
    }
}