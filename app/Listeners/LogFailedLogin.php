<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Request;

class LogFailedLogin
{
    /**
     * Handle failed logins and log them (Audit Logging - OWASP ASVS V7 compliance).
     * Intercepts failed password attempts to write detailed security audit registers.
     */
    public function handle(Failed $event): void
    {
        $user = null;
        // Check if an email key payload exists inside the tracking authentication payload array
        if (isset($event->credentials['email'])) {
            $user = User::where('email', $event->credentials['email'])->first();
        }

        // Insert a new audit footprint entry directly down into the database
        AuditLog::create([
            'user_id'     => $user ? $user->id : null, // Assign identity if account exists, else leave null
            'activity'    => 'AUTH_LOGIN_FAILED', // Flag indicating a failed authentication event
            'description' => 'Failed login attempt detected using email: ' . ($event->credentials['email'] ?? 'Unknown'),
            'ip_address'  => Request::ip(), // Log source device client IP address trace
            'user_agent'  => Request::header('User-Agent'), // Log operating browser fingerprint signature details
        ]);
    }
}