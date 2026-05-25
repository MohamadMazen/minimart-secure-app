<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

class TrustHosts extends Middleware
{
    /**
     * Get the host patterns that should be trusted.
     * This middleware prevents HTTP Host Header Injection attacks by forcing the 
     * application to only respond to specific domain structures.
     *
     * @return array<int, string|null>
     */
    public function hosts(): array
    {
        return [
            // Automatically trusts the main application URL defined in your .env file along with all its subdomains
            $this->allSubdomainsOfApplicationUrl(),
        ];
    }
}