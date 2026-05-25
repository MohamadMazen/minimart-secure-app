<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     * This processes the unique activation link clicked inside the user's email inbox.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Check if the user has already completed email verification previously
        if ($request->user()->hasVerifiedEmail()) {
            // Send them straight to the intended homepage dashboard with a verified query parameter
            return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
        }

        // Attempt to update the user record to mark the timestamp of validation
        if ($request->user()->markEmailAsVerified()) {
            // Trigger an internal Laravel system event indicating a successful email verification
            event(new Verified($request->user()));
        }

        // Redirect the user to the application dashboard with the verification success query flag
        return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
    }
}