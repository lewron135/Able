<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Employer\ApplicantController as EmployerApplicantController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Employer\JobListingController as EmployerJobListingController;
use App\Http\Controllers\Employer\ProfileController as EmployerProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\Seeker\DashboardController as SeekerDashboardController;
use App\Http\Controllers\Seeker\EducationController as SeekerEducationController;
use App\Http\Controllers\Seeker\ExperienceController as SeekerExperienceController;
use App\Http\Controllers\Seeker\ProfileController as SeekerProfileController;
use App\Http\Controllers\Seeker\SavedJobController as SeekerSavedJobController;
use App\Http\Controllers\Seeker\SkillController as SeekerSkillController;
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
Route::get('/', HomeController::class)->name('home');
Route::get('/lowongan', [JobController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobListing}', [JobController::class, 'show'])->name('jobs.show');

Route::middleware(['auth', 'role:seeker'])->group(function () {
    Route::post('/lowongan/{jobListing}/lamar', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/pelamar/dashboard', [SeekerDashboardController::class, 'index'])->name('seeker.dashboard');
    Route::delete('/pelamar/lamaran/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

    // Lowongan tersimpan
    Route::get('/pelamar/tersimpan', [SeekerSavedJobController::class, 'index'])->name('seeker.saved.index');
    Route::post('/lowongan/{jobListing}/simpan', [SeekerSavedJobController::class, 'store'])->name('seeker.saved.store');
    Route::delete('/lowongan/{jobListing}/simpan', [SeekerSavedJobController::class, 'destroy'])->name('seeker.saved.destroy');

    // Profil pelamar
    Route::prefix('/pelamar/profil')->name('seeker.')->group(function () {
        Route::get('/', [SeekerProfileController::class, 'show'])->name('profile.show');
        Route::get('/ubah', [SeekerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/ubah', [SeekerProfileController::class, 'update'])->name('profile.update');

        Route::resource('pengalaman', SeekerExperienceController::class)
            ->parameters(['pengalaman' => 'experience'])
            ->except(['index', 'show'])
            ->names('experiences');
        Route::resource('pendidikan', SeekerEducationController::class)
            ->parameters(['pendidikan' => 'education'])
            ->except(['index', 'show'])
            ->names('educations');

        Route::post('/keahlian', [SeekerSkillController::class, 'store'])->name('skills.store');
        Route::get('/keahlian/{index}/ubah', [SeekerSkillController::class, 'edit'])->whereNumber('index')->name('skills.edit');
        Route::put('/keahlian/{index}', [SeekerSkillController::class, 'update'])->whereNumber('index')->name('skills.update');
        Route::delete('/keahlian/{index}', [SeekerSkillController::class, 'destroy'])->whereNumber('index')->name('skills.destroy');
    });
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
    Route::get('/dashboard', [EmployerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [EmployerProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [EmployerProfileController::class, 'update'])->name('profile.update');
    Route::resource('lowongan', EmployerJobListingController::class)
        ->parameters(['lowongan' => 'jobListing'])
        ->names('jobs')
        ->except('show');
    Route::get('/lowongan/{jobListing}/pelamar', [EmployerApplicantController::class, 'index'])->name('applicants');
    Route::patch('/lamaran/{application}/status', [EmployerApplicantController::class, 'updateStatus'])->name('applications.status');
});


// ===== ADMIN + PROFIL PELAMAR (Ivan) — role:admin / role:seeker ============
Route::middleware(['auth', 'role:admin'])->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi perusahaan
    Route::get('/perusahaan', [AdminCompanyController::class, 'index'])->name('companies.index');
    Route::get('/perusahaan/{company}', [AdminCompanyController::class, 'show'])->name('companies.show');
    Route::get('/perusahaan/{company}/dokumen', [AdminCompanyController::class, 'document'])->name('companies.document');
    Route::patch('/perusahaan/{company}/verifikasi', [AdminCompanyController::class, 'verify'])->name('companies.verify');
    Route::patch('/perusahaan/{company}/tolak', [AdminCompanyController::class, 'reject'])->name('companies.reject');

    // Pengguna
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/pengguna/{user}/suspend', [AdminUserController::class, 'toggleSuspend'])->name('users.suspend');

    // Kategori pekerjaan (CRUD)
    Route::resource('kategori', AdminCategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->except(['show'])
        ->names('categories');
});
// (rencana awal)
// GET        /admin/dashboard                          -> admin.dashboard
// PATCH      /admin/perusahaan/{company}/verifikasi    -> admin.companies.verify
// GET/DELETE /admin/pengguna                           -> admin.users.*
// resource   /admin/kategori                           -> admin.categories.*
// GET/PUT    /pelamar/profil                           -> seeker.profile.edit / .update
// POST/DELETE /pelamar/profil/pengalaman               -> seeker.experiences.store / .destroy
// POST/DELETE /pelamar/profil/pendidikan               -> seeker.educations.store / .destroy
