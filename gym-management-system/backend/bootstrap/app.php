<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->job(new App\Jobs\ScanExpiringMemberships)->dailyAt('06:00');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        // API requests use bearer JWT authentication; no stateful SPA session is required.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Keep Laravel's default exception handling.
    })
    ->create();
