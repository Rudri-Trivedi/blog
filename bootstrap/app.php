<?php

use App\Http\Middleware\globleMiddleware;
use App\Http\Middleware\checkAuth;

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
         // 1. Global middleware
        $middleware->use([
            globleMiddleware::class,
            App\Http\Middleware\CheckAge::class,
        ]);
        
         // 2. Normal (aliased) middleware
         $middleware->alias([
        'checkAuth' => checkAuth :: class,
        'country' => globleMiddleware::class,
        'CheckAge' => \App\Http\Middleware\CheckAge::class,
        'CheckCountry' => \App\Http\Middleware\CheckCountry::class,
    ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
