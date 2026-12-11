<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'member.first.login' => \App\Http\Middleware\MemberFirstLogin::class,
            'dues.paid' => \App\Http\Middleware\EnsureDuesPaid::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
        $middleware->validateCsrfTokens(except: ['webhooks/*']); // Speso posts server-to-server; the request is signed instead
        $middleware->web(append: [\App\Http\Middleware\SecurityHeaders::class, \App\Http\Middleware\TrackVisits::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
