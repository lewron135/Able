<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Employer\ApplicantController as EmployerApplicantController;
use App\Http\Controllers\Employer\JobListingController as EmployerJobListingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\Seeker\DashboardController as SeekerDashboardController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Able
|--------------------------------------------------------------------------
| Daftar lengkap route ada di MASTERPLAN.md bagian 4.2.
| Setiap anggota menulis route-nya HANYA di bagian miliknya, supaya
| tidak bentrok saat merge pull request.
| Middleware peran: ->middleware(['auth', 'role:seeker|employer|admin'])
*/

// ===== FONDASI (Ganesha) ===================================================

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
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);
});

Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');


// ===== PELAMAR (Josep) — publik + role:seeker ==============================
Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobListing}', [JobController::class, 'show'])->name('jobs.show');

Route::middleware(['auth', 'role:seeker'])->group(function () {
    Route::post('/lowongan/{jobListing}/lamar', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/pelamar/dashboard', [SeekerDashboardController::class, 'index'])->name('seeker.dashboard');
    Route::delete('/pelamar/lamaran/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/lamaran/{application}/cv', [ApplicationController::class, 'cv'])->name('applications.cv');
});


// ===== PERUSAHAAN (Jason) — role:employer ==================================
// GET      /perusahaan/dashboard                       -> employer.dashboard
// resource /perusahaan/lowongan (tanpa show)           -> employer.jobs.*
// GET      /perusahaan/lowongan/{jobListing}/pelamar   -> employer.applicants
// PATCH    /perusahaan/lamaran/{application}/status    -> employer.applications.status
// GET/PUT  /perusahaan/profil                          -> employer.profile.edit / .update
Route::middleware(['auth', 'role:employer'])->prefix('perusahaan')->name('employer.')->group(function () {
    Route::resource('lowongan', EmployerJobListingController::class)
        ->parameters(['lowongan' => 'jobListing'])
        ->names('jobs')
        ->except('show');
    Route::get('/lowongan/{jobListing}/pelamar', [EmployerApplicantController::class, 'index'])->name('applicants');
    Route::patch('/lamaran/{application}/status', [EmployerApplicantController::class, 'updateStatus'])->name('applications.status');
});


// ===== ADMIN + PROFIL PELAMAR (Ivan) — role:admin / role:seeker ============
// GET        /admin/dashboard                          -> admin.dashboard
// PATCH      /admin/perusahaan/{company}/verifikasi    -> admin.companies.verify
// GET/DELETE /admin/pengguna                           -> admin.users.*
// resource   /admin/kategori                           -> admin.categories.*
// GET/PUT    /pelamar/profil                           -> seeker.profile.edit / .update
// POST/DELETE /pelamar/profil/pengalaman               -> seeker.experiences.store / .destroy
// POST/DELETE /pelamar/profil/pendidikan               -> seeker.educations.store / .destroy
