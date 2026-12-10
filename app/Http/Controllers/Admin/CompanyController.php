<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $companies = Company::with('user')
            ->when(array_key_exists($status, Company::STATUSES), fn ($query) => $query->where('verification_status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"));
            }))
            ->orderByRaw("case verification_status when 'pending' then 0 when 'rejected' then 1 else 2 end")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = Company::selectRaw('verification_status, count(*) as total')->groupBy('verification_status')->pluck('total', 'verification_status');

        return view('admin.companies.index', compact('companies', 'status', 'q', 'counts'));
    }

    public function show(Company $company): View
    {
        $company->load('user')->loadCount('jobListings');

        return view('admin.companies.show', compact('company'));
    }

    public function verify(Company $company): RedirectResponse
    {
        $company->approve();

        return redirect()->route('admin.companies.show', $company)
            ->with('success', "Perusahaan {$company->name} berhasil diverifikasi.");
    }

    public function reject(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [], ['rejection_reason' => 'alasan penolakan']);

        $company->reject($data['rejection_reason']);

        return redirect()->route('admin.companies.show', $company)
            ->with('success', "Perusahaan {$company->name} ditolak.");
    }

    /** Unduh dokumen legalitas (disimpan di disk privat 'local'). */
    public function document(Company $company): StreamedResponse
    {
        abort_unless($company->legal_document_path && Storage::disk('local')->exists($company->legal_document_path), 404, 'Dokumen legalitas tidak tersedia.');

        return Storage::disk('local')->download($company->legal_document_path);
    }
}
