<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     * This is where you can schedule cron jobs and automated tasks to run at specific times.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Example: Run the 'inspire' artisan command every single hour automatically
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Register the commands for the application.
     * This loads custom console commands so you can use them in your terminal via 'php artisan'.
     */
    protected function commands(): void
    {
        // Automatically discover and load all custom command files inside the app/Console/Commands directory
        $this->load(__DIR__.'/Commands');

        // Load closures-based console commands defined inside the routes/console.php file
        require base_path('routes/console.php');
    }
}