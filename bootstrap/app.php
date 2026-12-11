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
        // Hosting (Railway) meneruskan request lewat proxy; tanpa ini tautan jadi http.
        $middleware->trustProxies(at: '*');

        // Pemakaian: ->middleware(['auth', 'role:employer'])
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);

        // Pengguna yang disuspend admin otomatis dikeluarkan di setiap request.
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureNotSuspended::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Error 419 (sesi form kedaluwarsa, mis. halaman dibiarkan terbuka terlalu lama):
        // kembalikan ke form dengan isian yang sama dan pesan yang ramah. (Rizki)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('warning', 'Halaman sudah terbuka cukup lama, jadi formulir perlu dikirim ulang. Isianmu sudah dikembalikan, silakan isi password lalu kirim lagi.');
            }
        });
    })->create();
