<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     * Handles standard password update requests from inside a user's settings profile.
     */
    public function update(Request $request): RedirectResponse
    {
        // Validate inside an isolated named bag so validation messages don't clash with user profile forms
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'], // Double checks that old password is true
            'password' => ['required', Password::defaults(), 'confirmed'], // Checks new password criteria and confirmation
        ]);

        // Update and encrypt the freshly updated password string in the active user model record
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Return back to the settings view displaying a confirmation notice status block
        return back()->with('status', 'password-updated');
    }
}