<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request inspection.
     * Prevents already logged-in users from accessing guest-only screens like the Login or Registration forms.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Define default guards fallback configuration layers if none are explicitly declared
        $guards = empty($guards) ? [null] : $guards;

        // Loop checks through each auth check gate configuration pipeline
        foreach ($guards as $guard) {
            // If the operator session is already logged in, redirect them away from the login form to the dashboard home page
            if (Auth::guard($guard)->check()) {
                return redirect(RouteServiceProvider::HOME);
            }
        }

        // If the user is a guest, let them proceed through to the guest form views
        return $next($request);
    }
}