<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\SeekerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** Lihat profil + persentase kelengkapan. */
    public function show(Request $request): View
    {
        $user = $request->user();
        $user->load(['seekerProfile', 'accommodations', 'experiences', 'educations']);
        $profile = $user->seekerProfile ?? new SeekerProfile();

        return view('seeker.profile.show', [
            'user' => $user,
            'profile' => $profile,
            'completion' => $user->profileCompletion(),
        ]);
    }

    /** Form ubah biodata, ringkasan diri, dan akomodasi/disabilitas. */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load(['seekerProfile', 'accommodations']);

        return view('seeker.profile.edit', [
            'user' => $user,
            'profile' => $user->seekerProfile ?? new SeekerProfile(),
            'accommodations' => Accommodation::orderBy('name')->get(),
            'selectedAccommodations' => old('accommodations', $user->accommodations->pluck('id')->all()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'headline' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'about' => ['nullable', 'string', 'max:2000'],
            'disability_type' => ['nullable', 'string', 'max:150'],
            'disability_visibility' => ['required', Rule::in(array_keys(SeekerProfile::VISIBILITY))],
            'accommodations' => ['nullable', 'array'],
            'accommodations.*' => ['integer', 'exists:accommodations,id'],
        ], [], [
            'name' => 'nama lengkap',
            'phone' => 'nomor telepon',
            'headline' => 'posisi/headline',
            'location' => 'lokasi',
            'about' => 'ringkasan diri',
            'disability_type' => 'jenis disabilitas',
            'disability_visibility' => 'privasi informasi disabilitas',
        ]);

        $user = $request->user();
        $user->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null]);

        $user->seekerProfile()->updateOrCreate(['user_id' => $user->id], [
            'headline' => $data['headline'] ?? null,
            'location' => $data['location'] ?? null,
            'about' => $data['about'] ?? null,
            'disability_type' => $data['disability_type'] ?? null,
            'disability_visibility' => $data['disability_visibility'],
        ]);

        $user->accommodations()->sync($data['accommodations'] ?? []);

        return redirect()->route('seeker.profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
