<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class LogSuccessfulLogin
{
    /**
     * Handle successful logins and log them (Audit Logging - OWASP ASVS V7 compliance).
     * Records successful authorization actions to fulfill account tracking compliance requirements.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        // Write a successful session initiation event down to the security log table
        AuditLog::create([
            'user_id'     => $user->id, // Store target logged-in operator account identifier index
            'activity'    => 'AUTH_LOGIN_SUCCESS',
            'description' => 'User ' . $user->name . ' (' . $user->email . ') successfully logged into the system.',
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::header('User-Agent'),
        ]);
    }
}