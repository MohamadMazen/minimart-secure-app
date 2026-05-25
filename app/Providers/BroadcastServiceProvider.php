<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any web socket application services.
     * Activates live data push interactions for real-time applications.
     */
    public function boot(): void
    {
        // Generates authorization access channels supporting secure WebSockets transmissions
        Broadcast::routes();

        // Imports structural route definitions mapping backend server events to frontend socket clients
        require base_path('routes/channels.php');
    }
}