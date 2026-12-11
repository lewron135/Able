<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /** Tampilkan form masuk. */
    public function create()
    {
        return view('auth.login');
    }

    /** Proses masuk. */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Maksimal 5 kali salah per menit untuk satu email dari satu alamat IP.
        $limiterKey = 'login:'.Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return back()
                ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($limiterKey).' detik.'])
                ->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($limiterKey, 60);

            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($limiterKey);
        $request->session()->regenerate();

        $user = Auth::user();

        return redirect()
            ->intended(self::homeUrl($user))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    /** Proses keluar. */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('jobs.index')->with('success', 'Kamu sudah keluar dari akun.');
    }

    /**
     * Halaman tujuan setelah masuk, sesuai peran (User::homeRoute()).
     * Kalau route dashboard peran itu belum dibuat, arahkan ke daftar lowongan.
     */
    public static function homeUrl(User $user): string
    {
        $routeName = $user->homeRoute();

        return Route::has($routeName) ? route($routeName) : route('jobs.index');
    }
}
