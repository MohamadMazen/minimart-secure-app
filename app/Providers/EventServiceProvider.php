<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application lifecycle hooks.
     * Connects system state updates with specific responsive actions to decouples complex logic layers.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // When a new user completes the registration form, dispatch their inbox validation mail loop
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        
        // Listener hook tracking SUCCESSFUL authentications
        \Illuminate\Auth\Events\Login::class => [
            \App\Listeners\LogSuccessfulLogin::class,
        ],

        // Listener hook capturing FAILED authentication actions (Ensures OWASP ASVS V7 monitoring compliance)
        \Illuminate\Auth\Events\Failed::class => [
            \App\Listeners\LogFailedLogin::class,
        ],
    ];

    /**
     * Register any custom event configuration flags for your application.
     */
    public function boot(): void
    {
        // Provide runtime listeners here if needed
    }

    /**
     * Determine if events and listeners should be automatically discovered on disk.
     * Kept false to optimize file parsing performance by relying explicitly on the $listen blueprint mapping above.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}