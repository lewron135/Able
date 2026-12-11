<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobListingRequest;
use App\Models\Accommodation;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $company = $this->company($request);

        $jobs = $company->jobListings()
            ->with('category')
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('employer.jobs.index', compact('company', 'jobs'));
    }

    public function create(Request $request): View
    {
        return view('employer.jobs.form', $this->formData($this->company($request), new JobListing()));
    }

    public function store(JobListingRequest $request): RedirectResponse
    {
        $company = $this->company($request);

        $job = $company->jobListings()->create($request->safe()->except('accommodations'));
        $job->accommodations()->sync($request->validated('accommodations'));

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Lowongan "'.$job->title.'" berhasil dibuat.');
    }

    public function edit(Request $request, JobListing $jobListing): View
    {
        $this->authorizeOwner($request, $jobListing);

        return view('employer.jobs.form', $this->formData($this->company($request), $jobListing->load('accommodations')));
    }

    public function update(JobListingRequest $request, JobListing $jobListing): RedirectResponse
    {
        $this->authorizeOwner($request, $jobListing);

        $jobListing->update($request->safe()->except('accommodations'));
        $jobListing->accommodations()->sync($request->validated('accommodations'));

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Lowongan "'.$jobListing->title.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, JobListing $jobListing): RedirectResponse
    {
        $this->authorizeOwner($request, $jobListing);

        // Lamaran ikut terhapus lewat cascade, jadi file CV-nya dibersihkan dulu.
        foreach ($jobListing->applications as $application) {
            if ($application->cv_path
                && ! str_starts_with($application->cv_path, 'cvs/demo-')
                && Storage::disk('local')->exists($application->cv_path)) {
                Storage::disk('local')->delete($application->cv_path);
            }
        }

        $title = $jobListing->title;
        $jobListing->delete();

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Lowongan "'.$title.'" berhasil dihapus.');
    }

    private function company(Request $request): Company
    {
        $company = $request->user()->company;
        abort_unless($company, 403, 'Akun ini belum memiliki profil perusahaan.');

        return $company;
    }

    private function authorizeOwner(Request $request, JobListing $jobListing): void
    {
        abort_unless(
            $jobListing->company_id === $this->company($request)->id,
            403,
            'Lowongan ini bukan milik perusahaanmu.'
        );
    }

    private function formData(Company $company, JobListing $job): array
    {
        return [
            'company' => $company,
            'job' => $job,
            'categories' => Category::orderBy('name')->get(),
            'accommodations' => Accommodation::orderBy('name')->get(),
            'selectedAccommodations' => collect(old('accommodations', $job->exists ? $job->accommodations->pluck('id')->all() : []))
                ->map(fn ($id) => (int) $id)
                ->all(),
        ];
    }
}
