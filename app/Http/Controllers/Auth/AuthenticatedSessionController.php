<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     * Shows the login page layout to the visitor.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * Processes the login form submission.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validates email/password inputs and checks if credentials match the database record
        $request->authenticate();

        // Regenerates the session ID to protect against Session Fixation security attacks
        $request->session()->regenerate();

        // Redirects the user to the URL they tried to visit before logging in, or defaults to the Home Dashboard
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     * Logs the current user out of the application.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Triggers the web guard to clear session-based authentication records for the current user
        Auth::guard('web')->logout();

        // Flushes all current data out of the user's session and removes it
        $request->session()->invalidate();

        // Regenerates the CSRF token to prevent malicious cross-site scripting on the next page lifecycle
        $request->session()->regenerateToken();

        // Sends the logged-out user back to the website landing page
        return redirect('/');
    }
}