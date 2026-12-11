<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function create(): View
    {
        return view('seeker.profile.experience-form', ['experience' => new Experience()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->experiences()->create($this->validated($request));

        return redirect()->route('seeker.profile.show')->with('success', 'Pengalaman kerja ditambahkan.');
    }

    public function edit(Request $request, Experience $experience): View
    {
        $this->authorizeOwner($request, $experience);

        return view('seeker.profile.experience-form', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $this->authorizeOwner($request, $experience);
        $experience->update($this->validated($request));

        return redirect()->route('seeker.profile.show')->with('success', 'Pengalaman kerja diperbarui.');
    }

    public function destroy(Request $request, Experience $experience): RedirectResponse
    {
        $this->authorizeOwner($request, $experience);
        $experience->delete();

        return redirect()->route('seeker.profile.show')->with('success', 'Pengalaman kerja dihapus.');
    }

    private function authorizeOwner(Request $request, Experience $experience): void
    {
        abort_unless($experience->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        $request->merge(['is_current' => $request->boolean('is_current')]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'company_name' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'is_current' => ['boolean'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'title' => 'posisi',
            'company_name' => 'nama perusahaan',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'description' => 'deskripsi',
        ]);

        if ($data['is_current']) {
            $data['end_date'] = null;
        }
        unset($data['is_current']);

        return $data;
    }
}
