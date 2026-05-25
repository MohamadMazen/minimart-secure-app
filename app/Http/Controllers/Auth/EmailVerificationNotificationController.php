<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     * Resends the verification email if the user asks for a new activation link.
     */
    public function store(Request $request): RedirectResponse
    {
        // If the user already confirmed their email, skip sending and send them straight home
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        // Trigger the internal Laravel notification system to send a brand new email out
        $request->user()->sendEmailVerificationNotification();

        // Redirect back to the prompt view with a success alert message status
        return back()->with('status', 'verification-link-sent');
    }
}