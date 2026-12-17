<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        // Percayai cloudflared di laptop ini, supaya link jadi https
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        $middleware->redirectGuestsTo(function ($request) {
            $routeMiddlewares = $request->route()?->gatherMiddleware() ?? [];

            if (in_array('auth:nasabah', $routeMiddlewares)) {
                return route('nasalogin');
            }

            if (in_array('auth:petugas', $routeMiddlewares)) {
                return route('adminlogin');
            }

            if (in_array('auth:admin', $routeMiddlewares)) {
                return route('super.login');
            }

            return route('adminlogin');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();