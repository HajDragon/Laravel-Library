<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Ensure kernels are registered early so middleware aliases (like `isAdmin`) are
    // applied to the router before any middleware is resolved.
    ->withKernels()
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // register an alias so you can reference 'isAdmin' in middleware lists
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {http://localhost:8000/dashboard
        //
    })->create();
