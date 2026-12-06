<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing(['seekerProfile', 'accommodations', 'experiences', 'educations']);

        $activeStatus = (string) $request->query('status', '');
        if ($activeStatus !== '' && ! array_key_exists($activeStatus, Application::STATUSES)) {
            $activeStatus = '';
        }

        // Hitung jumlah lamaran per status untuk tab filter & statistik
        $countsByStatus = $user->applications()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $totalApplications = array_sum($countsByStatus);

        $applicationsQuery = $user->applications()
            ->with(['jobListing.company', 'jobListing.accommodations'])
            ->latest();

        if ($activeStatus !== '') {
            $applicationsQuery->where('status', $activeStatus);
        }

        $applications = $applicationsQuery->paginate(6)->withQueryString();

        // Lamaran yang sedang di tahap wawancara (untuk kartu sorotan di sidebar)
        $upcomingInterview = $user->applications()
            ->with('jobListing.company')
            ->where('status', 'interview')
            ->latest()
            ->first();

        // Hitung persentase kelengkapan profil
        $profile = $user->seekerProfile;
        $completionChecks = [
            filled($profile?->headline),
            filled($profile?->location),
            filled($profile?->about),
            filled($profile?->skills),
            $user->accommodations->isNotEmpty(),
            $user->experiences->isNotEmpty() || $user->educations->isNotEmpty(),
        ];
        $completedCount = count(array_filter($completionChecks));
        $profileCompletion = (int) round(($completedCount / count($completionChecks)) * 100);

        return view('seeker.dashboard', compact(
            'user',
            'applications',
            'activeStatus',
            'countsByStatus',
            'totalApplications',
            'upcomingInterview',
            'profileCompletion',
        ));
    }
}
