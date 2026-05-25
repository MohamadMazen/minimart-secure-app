<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" landing route screen redirect.
     * Specifies the fallback target page after standard authentication sequences finish.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and application route configurations.
     */
    public function boot(): void
    {
        // RateLimiter: Implements a global defense mechanism to limit incoming API request traffic volume spikes.
        RateLimiter::for('api', function (Request $request) {
            // Limits connections to 60 hits per minute per user ID sequence, falling back to client IP coordinates
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Map web browser and backend stateless API routes to their matching middleware groups
        $this->routes(function () {
            // API Layer: Enforces structural prefixes, api throttling rules, and stateless payload behaviors
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Web Layer: Loads state preservation components like sessions, cookie encryption, and CSRF filters
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}