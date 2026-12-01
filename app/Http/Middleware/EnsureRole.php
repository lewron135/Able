<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi route hanya untuk peran tertentu.
 *
 * Contoh:
 *   Route::middleware(['auth', 'role:employer'])->group(...);
 *   Route::middleware(['auth', 'role:seeker,admin'])->group(...); // salah satu peran
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->hasRole(...$roles), 403, 'Kamu tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
