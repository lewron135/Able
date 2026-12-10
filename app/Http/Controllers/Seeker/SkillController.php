<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Keahlian disimpan sebagai teks dipisah koma di seeker_profiles.skills; di sini dikelola per item. */
class SkillController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['skill' => ['required', 'string', 'max:60', 'not_regex:/,/']], [
            'skill.not_regex' => 'Keahlian tidak boleh mengandung tanda koma.',
        ], ['skill' => 'keahlian']);

        $skills = $this->skills($request);
        if (collect($skills)->contains(fn ($s) => mb_strtolower($s) === mb_strtolower(trim($data['skill'])))) {
            return back()->withErrors(['skill' => 'Keahlian itu sudah ada di daftarmu.'])->withInput();
        }
        $skills[] = trim($data['skill']);
        $this->save($request, $skills);

        return redirect()->route('seeker.profile.show')->with('success', 'Keahlian ditambahkan.');
    }

    public function edit(Request $request, int $index): View
    {
        $skills = $this->skills($request);
        abort_unless(isset($skills[$index]), 404);

        return view('seeker.profile.skill-form', ['index' => $index, 'skill' => $skills[$index]]);
    }

    public function update(Request $request, int $index): RedirectResponse
    {
        $skills = $this->skills($request);
        abort_unless(isset($skills[$index]), 404);

        $data = $request->validate(['skill' => ['required', 'string', 'max:60', 'not_regex:/,/']], [
            'skill.not_regex' => 'Keahlian tidak boleh mengandung tanda koma.',
        ], ['skill' => 'keahlian']);

        $skills[$index] = trim($data['skill']);
        $this->save($request, $skills);

        return redirect()->route('seeker.profile.show')->with('success', 'Keahlian diperbarui.');
    }

    public function destroy(Request $request, int $index): RedirectResponse
    {
        $skills = $this->skills($request);
        abort_unless(isset($skills[$index]), 404);

        unset($skills[$index]);
        $this->save($request, array_values($skills));

        return redirect()->route('seeker.profile.show')->with('success', 'Keahlian dihapus.');
    }

    private function skills(Request $request): array
    {
        // Baca langsung dari DB (bukan relasi ter-cache) supaya selalu data terbaru.
        return $request->user()->seekerProfile()->first()?->skillList() ?? [];
    }

    private function save(Request $request, array $skills): void
    {
        $request->user()->seekerProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['skills' => implode(', ', $skills) ?: null],
        );
    }
}
