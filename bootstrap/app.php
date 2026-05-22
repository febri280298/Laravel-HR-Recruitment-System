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
        // Pasang middleware di akhir stack:
        // - CheckReleaseDate: harus jalan SETELAH StartSession agar bisa cek auth()
        //   (kalau prepend, session belum loaded → admin/HRD selalu dianggap guest)
        // - SecurityHeaders: paling akhir supaya header pasti ke-set ke response
        $middleware->web(append: [
            \App\Http\Middleware\CheckLicense::class,
            \App\Http\Middleware\CheckReleaseDate::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
