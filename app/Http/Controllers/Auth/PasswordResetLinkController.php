<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     * Shows the "Forgot your password?" recovery form where the user types their email address.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     * Generates a recovery token and emails it to the user.
     */
    public function store(Request $request): RedirectResponse
    {
        // Enforce basic structured validation checking for a clean target email format
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Use Laravel core's Password Broker to build the secure token link and fire the notification mail
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // If successful, head back showing a success green text, otherwise fail with error validation text.
        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}