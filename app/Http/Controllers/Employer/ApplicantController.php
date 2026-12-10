<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    /** Daftar pelamar untuk satu lowongan, bisa difilter per status. */
    public function index(Request $request, JobListing $jobListing): View
    {
        abort_unless($this->owns($request, $jobListing), 403, 'Lowongan ini bukan milik perusahaanmu.');

        $activeStatus = (string) $request->query('status', '');
        if (! array_key_exists($activeStatus, Application::STATUSES)) {
            $activeStatus = '';
        }

        $countsByStatus = $jobListing->applications()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $applications = $jobListing->applications()
            ->with('user.seekerProfile', 'user.accommodations')
            ->when($activeStatus !== '', fn ($q) => $q->where('status', $activeStatus))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employer.applicants', [
            'job' => $jobListing,
            'applications' => $applications,
            'activeStatus' => $activeStatus,
            'countsByStatus' => $countsByStatus,
            'totalApplications' => $countsByStatus->sum(),
        ]);
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $application->loadMissing('jobListing', 'user');
        abort_unless(
            $application->jobListing && $this->owns($request, $application->jobListing),
            403,
            'Lamaran ini bukan untuk lowongan perusahaanmu.'
        );

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
        ], [
            'status.required' => 'Pilih status lamaran.',
            'status.in' => 'Status lamaran tidak valid.',
        ]);

        $application->update(['status' => $data['status']]);

        return back()->with('success', 'Status lamaran '.$application->user->name.' diubah menjadi '.$application->statusLabel().'.');
    }

    private function owns(Request $request, JobListing $jobListing): bool
    {
        $company = $request->user()->company;

        return $company !== null && $jobListing->company_id === $company->id;
    }
}
