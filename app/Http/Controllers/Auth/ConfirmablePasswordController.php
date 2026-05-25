<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     * Prompts the user to re-enter their password before entering highly secure areas.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     * Verifies if the password confirmation input matches the actual logged-in user.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validates the password against the current user's recorded email address
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            // Throw a validation error back to the screen if the passwords do not match
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        // Stores a timestamp in the session so the system remembers the password was confirmed recently
        $request->session()->put('auth.password_confirmed_at', time());

        // Proceeds to let them access the intended sensitive page area
        return redirect()->intended(RouteServiceProvider::HOME);
    }
}