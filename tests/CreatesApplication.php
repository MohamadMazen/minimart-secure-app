<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Create the Laravel application instance.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }

    /**
     * Helper method to create a test user.
     */
    protected function createTestUser(array $attributes = [])
    {
        return \App\Models\User::factory()->create($attributes);
    }

    /**
     * Helper method to sign in a user.
     */
    protected function signIn($user = null)
    {
        $user = $user ?: $this->createTestUser();

        $this->actingAs($user);

        return $user;
    }

    /**
     * Disable exception handling for debugging tests.
     */
    protected function disableExceptionHandling(): void
    {
        $this->withoutExceptionHandling();
    }

    /**
     * Enable all middleware during tests.
     */
    protected function enableMiddleware(): void
    {
        $this->withMiddleware();
    }

    /**
     * Disable middleware during tests.
     */
    protected function disableMiddleware(): void
    {
        $this->withoutMiddleware();
    }

    /**
     * Set up common headers for API testing.
     */
    protected function apiHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }
}