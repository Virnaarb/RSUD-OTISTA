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
        // Tamu / sesi habis → halaman login SIPEKA (route bernama 'sipeka.login', bukan 'login').
        // Panel /admin tetap memakai halaman login Filament sendiri.
        $middleware->redirectGuestsTo(fn () => route('sipeka.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
