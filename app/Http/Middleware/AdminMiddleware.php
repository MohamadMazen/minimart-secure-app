<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog; // Include the AuditLog model to record security event logs
use Symfony\\Component\\HttpFoundation\\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request route interception task.
     * Enforces rigid route access control policies conforming to OWASP ASVS V4 / A5 (Access Control).
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Intercept unauthenticated traffic and force redirect them to the sign-in endpoint page
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Access control check: Block any authentic user who does not have an explicit 'admin' role flag
        if (Auth::user()->role !== 'admin') {
            
            // Security Violation Audit Logging (SSDF PW.6 standard) - Track malicious route scanning attempts
            AuditLog::create([
                'user_id'     => Auth::id(),
                'activity'    => 'SUSPICIOUS_ACCESS_VIOLATION',
                'description' => 'User ' . Auth::user()->name . ' (' . Auth::user()->email . ') attempted to access unauthorized path: ' . $request->getRequestUri(),
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->header('User-Agent'),
            ]);

            // Halt request execution immediately, throwing an explicit HTTP 403 Forbidden access error view
            abort(403, 'Unauthorized action.');
        }

        // If the user is verified as an active administrator, pass the request along to the next core route pipeline lifecycle step
        return $next($request);
    }
}