<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | Test: Login Page Loads
    |--------------------------------------------------------------------------
    */

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: User Can Login Successfully
    |--------------------------------------------------------------------------
    */

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // Create dummy user
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        // Attempt login
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Assert authenticated
        $this->assertAuthenticated();

        // Redirect to dashboard
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Invalid Password Cannot Login
    |--------------------------------------------------------------------------
    */

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        // Create dummy user
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        // Attempt login with wrong password
        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        // User should remain guest
        $this->assertGuest();

        // Redirect back to login
        $response->assertRedirect('/login');

        // Validation error exists
        $response->assertSessionHasErrors();
    }

    /*
    |--------------------------------------------------------------------------
    | Test: User Can Logout
    |--------------------------------------------------------------------------
    */

    public function test_users_can_logout(): void
    {
        // Create user
        $user = User::factory()->create();

        // Login user
        $response = $this->actingAs($user)->post('/logout');

        // Assert logout success
        $this->assertGuest();

        // Redirect homepage
        $response->assertRedirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Guest Redirected From Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_guest_users_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Authenticated User Can Access Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_authenticated_users_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Admin Can Access Audit Logs
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_access_audit_logs(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/admin/audit-logs');

        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Normal User Cannot Access Audit Logs
    |--------------------------------------------------------------------------
    */

    public function test_normal_user_cannot_access_audit_logs(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->get('/admin/audit-logs');

        $response->assertStatus(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Root URL Redirect Logic
    |--------------------------------------------------------------------------
    */

    public function test_guest_is_redirected_to_login_from_root(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_is_redirected_to_dashboard_from_root(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect('/dashboard');
    }
}