<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyProfileRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('employer.profile', ['company' => $this->company($request)]);
    }

    public function update(CompanyProfileRequest $request): RedirectResponse
    {
        $company = $this->company($request);
        $data = $request->safe()->except('legal_document');
        $oldDocument = null;

        if ($request->hasFile('legal_document')) {
            $oldDocument = $company->legal_document_path;
            $data['legal_document_path'] = $request->file('legal_document')->store('legal-documents', 'local');
        }

        // Perusahaan yang ditolak diajukan ulang ke antrean verifikasi.
        if ($company->verification_status === Company::STATUS_REJECTED) {
            $data['verification_status'] = Company::STATUS_PENDING;
            $data['rejection_reason'] = null;
        }

        $company->update($data);

        if ($oldDocument) {
            Storage::disk('local')->delete($oldDocument);
        }

        return redirect()->route('employer.profile.edit')->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    private function company(Request $request): Company
    {
        $company = $request->user()->company;
        abort_unless($company, 403, 'Akun ini belum memiliki profil perusahaan.');

        return $company;
    }
}
