<?php

use App\Http\Middleware\CheckInstalled;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\HandleSeoRedirects;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\StorefrontMaintenance;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            SecurityHeaders::class,
            CheckInstalled::class,
            HandleSeoRedirects::class,
            StorefrontMaintenance::class,
        ]);

        $middleware->alias([
            'admin' => EnsureAdminAccess::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'webhooks/razorpay',
            'webhooks/stripe',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
