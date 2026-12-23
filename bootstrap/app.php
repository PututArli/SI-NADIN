<?php

use App\Http\Middleware\EnsureAccountActive;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\NavigasiFormulir;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\WajibGantiSandi;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SecurityHeaders::class,
        ], prepend: [
            NavigasiFormulir::class,
        ]);

        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'active.account' => EnsureAccountActive::class,
            'ganti.sandi' => WajibGantiSandi::class,
            'no.cache' => PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi berakhir. Silakan masuk kembali.'], 401);
            }

            return redirect()
                ->guest(route('login'))
                ->with('status', 'Masuk dulu untuk membuka halaman itu.');
        });

        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Token keamanan formulir kedaluwarsa. Muat ulang halaman.'], 419);
            }

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Halaman tadi terlalu lama terbuka. Masuk lagi, lalu ulangi.']);
        });
    })->create();
