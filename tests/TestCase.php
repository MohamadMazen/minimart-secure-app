<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;
    use WithFaker;

    /**
     * Create and authenticate a user.
     */
    protected function signIn(?User $user = null): User
    {
        $user = $user ?: User::factory()->create();

        $this->actingAs($user);

        return $user;
    }

    /**
     * Create admin user.
     */
    protected function createAdmin(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'admin',
        ], $attributes));
    }

    /**
     * Create normal user.
     */
    protected function createUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'user',
        ], $attributes));
    }

    /**
     * Default JSON headers.
     */
    protected function jsonHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Disable exception handling quickly.
     */
    protected function disableExceptionHandling(): void
    {
        $this->withoutExceptionHandling();
    }

    /**
     * Assert user is authenticated.
     */
    protected function assertUserAuthenticated(): void
    {
        $this->assertAuthenticated();
    }

    /**
     * Assert guest user.
     */
    protected function assertUserGuest(): void
    {
        $this->assertGuest();
    }
}