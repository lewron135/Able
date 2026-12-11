<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi form profil perusahaan. Status verifikasi sengaja tidak ada di sini. */
class CompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isEmployer();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'industry' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'url', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
            'legal_registration_number' => ['nullable', 'string', 'max:100'],
            'legal_document' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'website.url' => 'Website harus berupa alamat lengkap, misalnya https://perusahaan.com.',
            'legal_document.mimes' => 'Dokumen legalitas harus berupa file PDF.',
            'legal_document.max' => 'Ukuran dokumen legalitas maksimal 5 MB.',
            'legal_document.uploaded' => 'Dokumen legalitas gagal diunggah. Ukuran maksimal 5 MB.',
        ];
    }
}
