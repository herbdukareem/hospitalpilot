<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'module' => \App\Shared\Middleware\CheckModuleAccess::class,
            'institution' => \App\Shared\Middleware\EnsureInstitutionScope::class,
        ]);

        // Add security headers to all API responses
        $middleware->api(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        // Note: EnsureFrontendRequestsAreStateful middleware removed
        // We're using stateless API token authentication, not SPA cookie-based auth
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
