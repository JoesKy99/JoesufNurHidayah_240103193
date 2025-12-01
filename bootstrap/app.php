<?php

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
<<<<<<< HEAD
   ->withMiddleware(function (Middleware $middleware) {

    // Fix Route [login] not defined (Laravel 11 Sanctum API)
    $middleware->redirectGuestsTo(fn() => null);

    // Daftar alias middleware
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})


=======
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
>>>>>>> d2eb5604e5f158ac842f9402f470afc58e1d002b
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
