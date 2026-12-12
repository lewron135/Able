<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Category;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isEmployer()) {
            // Teruskan pesan flash (mis. "Selamat datang") ke dashboard.
            $request->session()->reflash();

            return redirect()->route('employer.dashboard');
        }

        $query = JobListing::query()
            ->with(['company', 'category', 'accommodations'])
            ->open()
            ->fromPublicCompany();

        // Filter kata kunci (judul lowongan atau nama perusahaan)
        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$keyword}%"));
            });
        }

        // Filter lokasi
        if ($request->filled('location')) {
            $location = trim((string) $request->input('location'));
            $query->where('location', 'like', "%{$location}%");
        }

        // Filter kategori
        if ($request->filled('category')) {
            $categoryParam = $request->input('category');
            $query->whereHas('category', function ($c) use ($categoryParam) {
                if (is_numeric($categoryParam)) {
                    $c->where('id', (int) $categoryParam);
                } else {
                    $c->where('slug', $categoryParam);
                }
            });
        }

        // Filter tipe kerja (remote / hybrid / onsite)
        $workTypes = array_filter((array) $request->input('work_type', []));
        if (! empty($workTypes)) {
            $query->whereIn('work_type', $workTypes);
        }

        // Filter jadwal kerja (full_time / part_time / contract / internship)
        $employmentTypes = array_filter((array) $request->input('employment_type', []));
        if (! empty($employmentTypes)) {
            $query->whereIn('employment_type', $employmentTypes);
        }

        // Filter gaji minimum (dalam jutaan rupiah atau nominal rupiah)
        if ($request->filled('salary_min')) {
            $minSalary = (int) $request->input('salary_min');
            if ($minSalary > 0) {
                $minRupiah = $minSalary < 1000 ? $minSalary * 1_000_000 : $minSalary;
                $query->where(function ($q) use ($minRupiah) {
                    $q->where('salary_max', '>=', $minRupiah)
                        ->orWhere('salary_min', '>=', $minRupiah);
                });
            }
        }

        // Filter akomodasi (lowongan harus memiliki semua akomodasi yang dicentang)
        $selectedAccommodations = array_values(array_filter(array_map(
            'intval',
            (array) $request->input('accommodations', [])
        )));
        foreach ($selectedAccommodations as $accId) {
            $query->whereHas('accommodations', fn ($q) => $q->where('accommodations.id', $accId));
        }

        // Pengurutan
        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'salary_high' => $query->orderByDesc('salary_max')->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        $jobs = $query->paginate(9)->withQueryString();

        $accommodations = Accommodation::orderBy('id')->get();
        $categories = Category::orderBy('name')->get();
        $locations = JobListing::open()
            ->fromPublicCompany()
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('jobs.index', compact(
            'jobs',
            'accommodations',
            'categories',
            'locations',
            'selectedAccommodations',
            'employmentTypes',
            'workTypes',
            'sort',
        ));
    }

    public function show(JobListing $jobListing): View
    {
        $jobListing->load(['company', 'category', 'accommodations']);

        abort_unless($jobListing->canBeViewedBy(auth()->user()), 404);

        $existingApplication = null;
        if (auth()->check()) {
            $existingApplication = $jobListing->applications()
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('jobs.show', [
            'job' => $jobListing,
            'existingApplication' => $existingApplication,
        ]);
    }
}
