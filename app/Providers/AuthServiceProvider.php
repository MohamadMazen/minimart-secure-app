<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     * Links database models with designated authorization classes to enforce explicit access control policies.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization middleware validation services.
     * Configures authorization boundaries, gates, and identity verification helpers.
     */
    public function boot(): void
    {
        // Example: Gate::define('view-dashboard', function($user) { return $user->is_admin; });
    }
}