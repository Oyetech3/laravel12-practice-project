<?php

use App\Http\Middleware\GlobalMiddleware;
use App\Http\Middleware\TeachersMiddlewhere;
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
        //
        $middleware->use([
            GlobalMiddleware::class
        ]);
        $middleware->alias([
            "teachers" => TeachersMiddlewhere::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
