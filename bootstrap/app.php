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
        // Pengguna yang sudah masuk dan membuka /masuk atau /daftar diarahkan ke profil.
        $middleware->redirectUsersTo(fn () => route('profile'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
