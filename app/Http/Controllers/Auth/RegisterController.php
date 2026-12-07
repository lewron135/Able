<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Company;
use App\Models\SeekerProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /** Tampilkan form daftar. */
    public function create()
    {
        return view('auth.register');
    }

    /** Simpan akun baru, lalu langsung masuk. */
    public function store(RegisterRequest $request)
    {
        $data = $request->validated();

        // Pakai transaksi supaya user dan profil/perusahaannya tersimpan bersamaan.
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'], // otomatis di-hash (cast 'hashed' di model User)
                'role' => $data['role'],
            ]);

            if ($user->isEmployer()) {
                // Perusahaan baru belum terverifikasi sampai dicek admin.
                Company::create([
                    'user_id' => $user->id,
                    'name' => $data['company_name'],
                ]);
            } else {
                // Profil kosong, nanti dilengkapi di halaman Profil.
                SeekerProfile::create(['user_id' => $user->id]);
            }

            return $user;
        });

        Auth::login($user);
        request()->session()->regenerate();

        $message = $user->isEmployer()
            ? 'Akun perusahaan berhasil dibuat. Lowonganmu akan tampil setelah perusahaan diverifikasi admin.'
            : 'Akun berhasil dibuat. Selamat datang, '.$user->name.'!';

        return redirect(LoginController::homeUrl($user))->with('success', $message);
    }
}
