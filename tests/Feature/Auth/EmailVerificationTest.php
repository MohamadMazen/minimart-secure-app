<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | Test: Verification Page Loads
    |--------------------------------------------------------------------------
    */

    public function test_email_verification_screen_can_be_rendered(): void
    {
        // Create unverified user
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Access verification page
        $response = $this->actingAs($user)
            ->get('/verify-email');

        // Assert success
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Email Can Be Verified Successfully
    |--------------------------------------------------------------------------
    */

    public function test_email_can_be_verified(): void
    {
        // Create unverified user
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Fake verification event
        Event::fake();

        // Generate valid signed verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id'   => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        // Visit verification link
        $response = $this->actingAs($user)
            ->get($verificationUrl);

        // Assert verified event dispatched
        Event::assertDispatched(Verified::class);

        // Assert email verified
        $this->assertTrue(
            $user->fresh()->hasVerifiedEmail()
        );

        // Redirect after verification
        $response->assertRedirect(
            RouteServiceProvider::HOME . '?verified=1'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Invalid Verification Hash Fails
    |--------------------------------------------------------------------------
    */

    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        // Create unverified user
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Create invalid signed URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id'   => $user->id,
                'hash' => sha1('wrong-email'),
            ]
        );

        // Attempt verification
        $response = $this->actingAs($user)
            ->get($verificationUrl);

        // Assert email still unverified
        $this->assertFalse(
            $user->fresh()->hasVerifiedEmail()
        );

        // Optional security validation
        $response->assertStatus(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Guest Cannot Access Verification Page
    |--------------------------------------------------------------------------
    */

    public function test_guest_users_are_redirected_from_verification_page(): void
    {
        $response = $this->get('/verify-email');

        $response->assertRedirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Verified Users Redirect Automatically
    |--------------------------------------------------------------------------
    */

    public function test_verified_users_are_redirected_from_verification_page(): void
    {
        // Create verified user
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        // Access verification page
        $response = $this->actingAs($user)
            ->get('/verify-email');

        // Redirect to dashboard
        $response->assertRedirect(
            RouteServiceProvider::HOME
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test: Verification Link Expires
    |--------------------------------------------------------------------------
    */

    public function test_expired_verification_link_fails(): void
    {
        // Create unverified user
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Generate expired signed URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinutes(10),
            [
                'id'   => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        // Attempt verification
        $response = $this->actingAs($user)
            ->get($verificationUrl);

        // Assert forbidden access
        $response->assertStatus(403);

        // Assert still unverified
        $this->assertFalse(
            $user->fresh()->hasVerifiedEmail()
        );
    }
}