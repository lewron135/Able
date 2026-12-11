<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Ringkasan lowongan dan lamaran milik perusahaan yang sedang masuk. */
    public function index(Request $request): View
    {
        $company = $request->user()->company;
        abort_unless($company, 403, 'Akun ini belum memiliki profil perusahaan.');

        $jobCounts = $company->jobListings()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $countsByStatus = $company->applications()
            ->selectRaw('applications.status, count(*) as total')
            ->groupBy('applications.status')
            ->pluck('total', 'status');

        $latestApplications = $company->applications()
            ->with(['user', 'jobListing'])
            ->latest('applications.created_at')
            ->take(5)
            ->get();

        return view('employer.dashboard', [
            'company' => $company,
            'openJobs' => (int) ($jobCounts['open'] ?? 0),
            'closedJobs' => (int) ($jobCounts['closed'] ?? 0),
            'countsByStatus' => $countsByStatus,
            'totalApplications' => (int) $countsByStatus->sum(),
            'latestApplications' => $latestApplications,
        ]);
    }
}
