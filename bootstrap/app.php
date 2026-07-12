<?php

use App\Http\Middleware\AuthenticateApiKey;
use App\Http\Middleware\BlockAbusiveIps;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetCurrentTenant;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'ip.block' => BlockAbusiveIps::class,
            'auth.apikey' => AuthenticateApiKey::class,
        ]);

        $middleware->web(append: [
            SetCurrentTenant::class,
            EnsureUserIsActive::class,
        ]);

        // Gateway callbacks are cross-site POSTs from payment providers.
        $middleware->preventRequestForgery(except: [
            'billing/callbacks/*',
            'webhooks/*',
        ]);

        // The tenant context must be set before route model binding so that
        // tenant-scoped models resolve (or 404) under the current tenant.
        $middleware->priority([
            StartSession::class,
            ShareErrorsFromSession::class,
            Authenticate::class,
            SetCurrentTenant::class,
            EnsureUserIsActive::class,
            SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
