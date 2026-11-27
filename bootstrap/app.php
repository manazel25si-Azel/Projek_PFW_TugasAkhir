<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware otorisasi berbasis role: ->middleware('checkrole:Admin')
        $middleware->alias([
            'checkrole' => CheckRole::class,
        ]);

        // Belum login lalu membuka halaman yang dilindungi 'auth' -> arahkan ke halaman login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Sudah login lalu membuka halaman khusus tamu (login/register/lupa password)
        // -> Admin ke dashboard admin, selain itu ke halaman Home
        $middleware->redirectUsersTo(
            fn () => auth()->user()?->isAdmin() ? route('admin.dashboard') : route('home')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
