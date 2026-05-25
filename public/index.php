<?php

// Import Laravel HTTP Kernel contract
use Illuminate\Contracts\Http\Kernel;

// Import HTTP Request class
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Laravel Application Start Time
|--------------------------------------------------------------------------
|
| Records the start time of the application execution.
|
| Used for:
| - Performance monitoring
| - Request execution timing
| - Debugging
|
*/

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is placed into maintenance mode
| using the Artisan "down" command, Laravel will load
| the maintenance file instead of booting the framework.
|
| This prevents errors while maintenance is active.
|
*/

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {

    // Load maintenance mode page
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer automatically generates an autoloader
| for all application classes and dependencies.
|
| This removes the need for manual file includes.
|
*/

require __DIR__ . '/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Bootstrap The Laravel Application
|--------------------------------------------------------------------------
|
| Loads and initializes the Laravel application instance.
|
*/

$app = require_once __DIR__ . '/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Create HTTP Kernel Instance
|--------------------------------------------------------------------------
|
| The HTTP Kernel handles all incoming HTTP requests
| and sends responses back to the browser.
|
*/

$kernel = $app->make(Kernel::class);

/*
|--------------------------------------------------------------------------
| Capture And Handle Incoming Request
|--------------------------------------------------------------------------
|
| Request::capture()
| Captures the current HTTP request from the browser.
|
| The kernel processes the request and generates
| an HTTP response.
|
*/

$response = $kernel->handle(

    // Capture incoming request
    $request = Request::capture()

// Send response back to browser
)->send();

/*
|--------------------------------------------------------------------------
| Terminate The Application
|--------------------------------------------------------------------------
|
| Performs cleanup tasks after the response is sent.
|
| Examples:
| - Closing sessions
| - Writing logs
| - Running queued termination callbacks
|
*/

$kernel->terminate($request, $response);