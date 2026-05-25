<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     * Allows public entry points to bypass the global 'php artisan down' server freeze wall.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Example: 'api/status-webhook-endpoint'
    ];
}