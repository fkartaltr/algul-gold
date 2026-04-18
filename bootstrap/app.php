<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('algul:sync-market-prices')
            ->everyFiveSeconds()
            ->withoutOverlapping(5);

        $schedule->command('contact:prune-messages')->dailyAt('03:15');
    })
    ->withMiddleware(function (Middleware $middleware) {
        $trusted = env('TRUSTED_PROXIES');
        if (is_string($trusted) && $trusted !== '') {
            $middleware->trustProxies(at: array_map('trim', explode(',', $trusted)));
        }

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'admin.sensitive' => \App\Http\Middleware\EnsureAdminSensitiveUnlocked::class,
            'admin.banned' => \App\Http\Middleware\BlockBannedAdminIp::class,
            'admin.allowlist' => \App\Http\Middleware\EnsureAdminAllowedIp::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
