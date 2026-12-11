<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedJobController extends Controller
{
    public function index(Request $request): View
    {
        // Lowongan yang ditutup tetap tampil; perusahaan yang belum terverifikasi disembunyikan.
        $jobs = $request->user()->savedJobs()
            ->fromVerifiedCompany()
            ->with(['company', 'category', 'accommodations'])
            ->orderByPivot('created_at', 'desc')
            ->paginate(9);

        return view('seeker.saved', compact('jobs'));
    }

    public function store(Request $request, JobListing $jobListing): RedirectResponse
    {
        abort_unless($jobListing->canBeViewedBy($request->user()), 404);

        $request->user()->savedJobs()->syncWithoutDetaching([$jobListing->id]);

        return back()->with('success', 'Lowongan "'.$jobListing->title.'" disimpan.');
    }

    public function destroy(Request $request, JobListing $jobListing): RedirectResponse
    {
        $request->user()->savedJobs()->detach($jobListing->id);

        return back()->with('success', 'Lowongan "'.$jobListing->title.'" dihapus dari tersimpan.');
    }
}
