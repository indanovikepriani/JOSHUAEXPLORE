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
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Mempercayai Proxy dari Server Railway
        $middleware->trustProxies(at: '*');
        
        // 2. JURUS PAMUNGKAS: Memaksa HTTPS langsung di sini (Tanpa AppServiceProvider)
        $middleware->append(function (\Illuminate\Http\Request $request, $next) {
            if (config('app.env') === 'production') {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
            return $next($request);
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();