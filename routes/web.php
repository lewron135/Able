<?php

use App\Models\Accommodation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route [NAMA_APP]
|--------------------------------------------------------------------------
| Daftar lengkap route ada di MASTERPLAN.md bagian 4.2.
| Setiap anggota menulis route-nya HANYA di bagian miliknya, supaya
| tidak bentrok saat merge pull request.
| Middleware peran: ->middleware(['auth', 'role:seeker|employer|admin'])
*/

// ===== FONDASI (Ganesha) ===================================================

// Halaman sambutan sementara.
// Josep: hapus route ini setelah route jobs.index (GET /) di bagian PELAMAR dibuat.
Route::get('/', function () {
    return view('home', [
        'accommodations' => Accommodation::orderBy('name')->get(),
    ]);
})->name('home');

// Referensi komponen UI untuk tim (boleh dihapus sebelum pengumpulan).
Route::get('/ui-kit', function () {
    $demoPaginator = new LengthAwarePaginator(
        items: range(1, 6),
        total: 60,
        perPage: 6,
        currentPage: max(1, (int) request('page', 3)),
        options: ['path' => url('/ui-kit'), 'pageName' => 'page'],
    );

    return view('ui-kit', compact('demoPaginator'));
})->name('ui-kit');

// ===== AUTH (Rizki) ========================================================
// GET/POST /masuk   -> login
// GET/POST /daftar  -> register (pilih peran: pelamar / perusahaan)
// POST     /keluar  -> logout


// ===== PELAMAR (Josep) — publik + role:seeker ==============================
// GET  /                                 -> jobs.index
// GET  /lowongan/{jobListing}            -> jobs.show
// POST /lowongan/{jobListing}/lamar      -> applications.store
// GET  /pelamar/dashboard                -> seeker.dashboard
// DELETE /pelamar/lamaran/{application}  -> applications.destroy
// GET  /lamaran/{application}/cv         -> applications.cv (pelamar pemilik / perusahaan pemilik lowongan)


// ===== PERUSAHAAN (Jason) — role:employer ==================================
// GET      /perusahaan/dashboard                       -> employer.dashboard
// resource /perusahaan/lowongan (tanpa show)           -> employer.jobs.*
// GET      /perusahaan/lowongan/{jobListing}/pelamar   -> employer.applicants
// PATCH    /perusahaan/lamaran/{application}/status    -> employer.applications.status
// GET/PUT  /perusahaan/profil                          -> employer.profile.edit / .update


// ===== ADMIN + PROFIL PELAMAR (Ivan) — role:admin / role:seeker ============
// GET        /admin/dashboard                          -> admin.dashboard
// PATCH      /admin/perusahaan/{company}/verifikasi    -> admin.companies.verify
// GET/DELETE /admin/pengguna                           -> admin.users.*
// resource   /admin/kategori                           -> admin.categories.*
// GET/PUT    /pelamar/profil                           -> seeker.profile.edit / .update
// POST/DELETE /pelamar/profil/pengalaman               -> seeker.experiences.store / .destroy
// POST/DELETE /pelamar/profil/pendidikan               -> seeker.educations.store / .destroy
