<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF (Cross-Site Request Forgery) verification.
     * Essential for protecting form POST actions from malicious cross-site submissions.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Exclude specific URIs here (e.g., external API webhooks like Stripe payments) that cannot submit token payloads
    ];
}