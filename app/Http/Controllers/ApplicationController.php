<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function store(StoreApplicationRequest $request, JobListing $jobListing): RedirectResponse
    {
        abort_unless($jobListing->company->is_verified, 404);

        if (! $jobListing->isOpen()) {
            return back()->with('error', 'Maaf, lowongan ini sudah ditutup dan tidak lagi menerima lamaran.');
        }

        $user = $request->user();

        $alreadyApplied = Application::where('job_listing_id', $jobListing->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('warning', 'Kamu sudah pernah mengirim lamaran untuk lowongan ini.');
        }

        $cvFile = $request->file('cv');
        $cvPath = $cvFile->store('cvs', 'local');

        Application::create([
            'job_listing_id' => $jobListing->id,
            'user_id' => $user->id,
            'cv_path' => $cvPath,
            'cv_original_name' => $cvFile->getClientOriginalName(),
            'cover_letter' => $request->input('cover_letter'),
            'interview_preference' => $request->input('interview_preference'),
            'accommodation_note' => $request->input('accommodation_note'),
            'share_accommodation' => $request->boolean('share_accommodation'),
            'status' => 'applied',
        ]);

        if (\Illuminate\Support\Facades\Route::has('seeker.dashboard')) {
            return redirect()
                ->route('seeker.dashboard')
                ->with('success', 'Lamaran untuk posisi '.$jobListing->title.' berhasil dikirim.');
        }

        return back()->with('success', 'Lamaran untuk posisi '.$jobListing->title.' berhasil dikirim.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        abort_unless($application->user_id === auth()->id(), 403, 'Kamu tidak berhak menarik lamaran ini.');

        if (! $application->canBeWithdrawn()) {
            return back()->with('error', 'Lamaran tidak dapat ditarik karena sudah masuk tahap '.$application->statusLabel().'.');
        }

        $title = $application->jobListing?->title ?? 'lowongan';

        // Hapus file CV jika bukan file demo seeder
        if ($application->cv_path && ! str_starts_with($application->cv_path, 'cvs/demo-') && Storage::disk('local')->exists($application->cv_path)) {
            Storage::disk('local')->delete($application->cv_path);
        }

        $application->delete();

        return back()->with('success', 'Lamaran untuk '.$title.' berhasil ditarik.');
    }

    public function cv(Application $application): StreamedResponse
    {
        $user = auth()->user();
        $application->loadMissing('jobListing.company');

        $isOwnerSeeker = $user && $application->user_id === $user->id;
        $isOwnerEmployer = $user && $user->isEmployer() && $application->jobListing?->company?->user_id === $user->id;

        abort_unless($isOwnerSeeker || $isOwnerEmployer, 403, 'Kamu tidak memiliki akses untuk mengunduh CV ini.');

        abort_unless(
            $application->cv_path && Storage::disk('local')->exists($application->cv_path),
            404,
            'File CV tidak ditemukan.'
        );

        $downloadName = $application->cv_original_name ?: basename($application->cv_path);

        return Storage::disk('local')->download($application->cv_path, $downloadName);
    }
}
