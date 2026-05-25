<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     * Conforms to OWASP ASVS standards by rendering profile review forms securely.
     */
    public function edit(Request $request): View
    {
        // Return view and supply the authenticated user data profile
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     * Sanitizes inputs safely using isolated Custom Request authorization parameter filters.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Populate validated fields directly back onto the active user object instance layer
        $request->user()->fill($request->validated());

        // Reset email verification token status if a user updates their current email address
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Commit field transformations down to the persistent database row records
        $request->user()->save();

        // Redirect back to profile setup displaying verification indicator tokens
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account permanently.
     * Enforces explicit access control protection mechanics before deleting data entities.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Secure account deletion by requesting confirmation of the operator's current active password
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Deauthenticate session cookies immediately before starting user record deletion
        Auth::logout();

        // Drop the targeted user configuration dataset row completely from the system ledger
        $user->delete();

        // Clean out active browser session instances completely
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}