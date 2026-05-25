<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     * Guards protected routes by intercepting unauthenticated sessions.
     */
    protected function redirectTo(Request $request): ?string
    {
        // If request demands structured API JSON outputs, return null; otherwise redirect web requests to the Named Login Route
        return $request->expectsJson() ? null : route('login');
    }
}