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
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'check.age' => \App\Http\Middleware\CheckAgeMiddleware::class,
            'check.location' => \App\Http\Middleware\CheckLocationMiddleware::class,
            'check.active' => \App\Http\Middleware\CheckActiveStatusMiddleware::class,
            'check.email' => \App\Http\Middleware\CheckEmailDomainMiddleware::class,
            'check.device' => \App\Http\Middleware\CheckDeviceMiddleware::class,
            'throttle.login' => \App\Http\Middleware\LoginThrottleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
