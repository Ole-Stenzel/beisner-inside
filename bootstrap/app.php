<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
| Startpunkt der Anwendung: Hier wird festgelegt, welche Adressen (routes)
| es gibt und welche Prüfungen (middleware) vor jeder Seite laufen.
*/
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Nicht angemeldete Besucher landen auf der Anmeldeseite.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('start'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
