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
        // CheckReleaseDate: block public access sebelum release date (admin/HRD bypass).
        // Pasang PALING DEPAN agar redirect ke /coming-soon terjadi sebelum middleware lain.
        $middleware->web(prepend: [
            \App\Http\Middleware\CheckReleaseDate::class,
        ]);
        // Pasang security headers di semua route web (bukan API) — di-append agar
        // berjalan paling akhir, sehingga header pasti ke-set bahkan untuk error response.
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
