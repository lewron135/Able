<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'seekers' => User::where('role', User::ROLE_SEEKER)->count(),
            'verified_companies' => Company::verified()->count(),
            'pending_companies' => Company::pending()->count(),
            // Lowongan aktif = berstatus open DAN milik perusahaan terverifikasi
            'active_jobs' => JobListing::open()->fromVerifiedCompany()->count(),
        ];

        $pendingCompanies = Company::pending()->with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pendingCompanies'));
    }
}
