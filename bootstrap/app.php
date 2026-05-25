<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

/**
 * Instantiates the main Laravel Application object.
 * * This object acts as the Service Container (Inversion of Control / IoC container),
 * which handles dependency injection across the entire framework execution lifecycle.
 *
 * @param string|null $_ENV['APP_BASE_PATH'] The absolute root path of the project.
 * Defaults to the parent directory of this file if not defined.
 */
$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

/**
 * Bind the HTTP Kernel implementation as a Singleton.
 * * This binds the 'Illuminate\Contracts\Http\Kernel' interface to your concrete 
 * 'App\Http\Kernel' class. This class handles incoming web requests, manages the 
 * global/group middleware stacks (such as Session handling, CSRF verification, and 
 * authentication), and routes the request to the correct controller.
 */
$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

/**
 * Bind the Console Kernel implementation as a Singleton.
 * * This binds the 'Illuminate\Contracts\Console\Kernel' interface to your concrete
 * 'App\Console\Kernel' class. It processes all incoming Command Line Interface (CLI)
 * execution flows, schedule rules, and background tasks triggered via Artisan.
 */
$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

/**
 * Bind the Exception Handler implementation as a Singleton.
 * * This binds the 'Illuminate\Contracts\Debug\ExceptionHandler' interface to your 
 * concrete 'App\Exceptions\Handler' class. This ensures all system runtime errors, 
 * unexpected bugs, and custom exceptions are routed through a single entry point to
 * log data correctly and display uniform error payloads (vital for preventing sensitive information disclosure).
 */
$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

/**
 * Returns the fully constructed and configured $app container instance back 
 * to the calling index.php script or artisan CLI binary to begin request processing.
 */
return $app;