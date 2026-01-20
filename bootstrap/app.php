<?php

use App\Http\Middleware\CheckMedswiftuser;
use App\Http\Middleware\CheckSuperuser;
use App\Http\Middleware\CheckTowswiftuser;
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
        $middleware->alias([
            'check.superuser' => CheckSuperuser::class,
            'check.towswift' => CheckTowswiftuser::class,
            'check.mediswift' => CheckMedswiftuser::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
