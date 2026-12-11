<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function create(): View
    {
        return view('seeker.profile.education-form', ['education' => new Education()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->educations()->create($this->validated($request));

        return redirect()->route('seeker.profile.show')->with('success', 'Riwayat pendidikan ditambahkan.');
    }

    public function edit(Request $request, Education $education): View
    {
        $this->authorizeOwner($request, $education);

        return view('seeker.profile.education-form', compact('education'));
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $this->authorizeOwner($request, $education);
        $education->update($this->validated($request));

        return redirect()->route('seeker.profile.show')->with('success', 'Riwayat pendidikan diperbarui.');
    }

    public function destroy(Request $request, Education $education): RedirectResponse
    {
        $this->authorizeOwner($request, $education);
        $education->delete();

        return redirect()->route('seeker.profile.show')->with('success', 'Riwayat pendidikan dihapus.');
    }

    private function authorizeOwner(Request $request, Education $education): void
    {
        abort_unless($education->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        $max = (int) date('Y') + 6;

        return $request->validate([
            'institution' => ['required', 'string', 'max:150'],
            'degree' => ['nullable', 'string', 'max:100'],
            'field_of_study' => ['nullable', 'string', 'max:150'],
            'start_year' => ['nullable', 'integer', 'min:1950', 'max:'.$max],
            'end_year' => ['nullable', 'integer', 'min:1950', 'max:'.$max, 'gte:start_year'],
        ], [], [
            'institution' => 'institusi',
            'degree' => 'jenjang',
            'field_of_study' => 'jurusan',
            'start_year' => 'tahun mulai',
            'end_year' => 'tahun selesai',
        ]);
    }
}
