<?php
// bootstrap/app.php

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
    ->withMiddleware(function (Middleware $middleware) {
        // Register middleware alias di sini
        $middleware->alias([
            'customer.auth' => \App\Http\Middleware\CustomerAuth::class,
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
        
        // Optional: tambahkan middleware ke grup
        $middleware->web([
            // middleware yang akan jalan di semua request web
        ]);
        
        $middleware->api([
            // middleware untuk API
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();