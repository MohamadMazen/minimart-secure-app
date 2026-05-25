<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application core services.
     * Executed first by the framework initialization layer to bind components into the service container.
     */
    public function register(): void
    {
        // Add custom interface dependencies bindings here if required
    }

    /**
     * Bootstrap any application services.
     * Triggered after all provider components register, making it ideal for initializing database schemas or global macros.
     */
    public function boot(): void
    {
        // Set application global defaults here
    }
}