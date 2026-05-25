<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     * This prevents sensitive security information from being sent back to the browser form if an error occurs.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     * Use this method to log errors or send them to third-party tracking services like Sentry or Bugsnag.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Put custom logging or error reporting logic here
        });
    }
}