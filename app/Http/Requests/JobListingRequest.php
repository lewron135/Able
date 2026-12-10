<?php

namespace App\Http\Requests;

use App\Models\JobListing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi form buat/ubah lowongan (dipakai oleh store dan update). */
class JobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isEmployer();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:150'],
            'work_type' => ['required', Rule::in(array_keys(JobListing::WORK_TYPES))],
            'employment_type' => ['required', Rule::in(array_keys(JobListing::EMPLOYMENT_TYPES))],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'status' => ['required', Rule::in(array_keys(JobListing::STATUSES))],
            // Akomodasi wajib dicantumkan: inilah inti platform Able.
            'accommodations' => ['required', 'array', 'min:1'],
            'accommodations.*' => ['integer', 'exists:accommodations,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul lowongan wajib diisi.',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'work_type.required' => 'Pilih tipe kerja.',
            'work_type.in' => 'Tipe kerja tidak valid.',
            'employment_type.required' => 'Pilih jenis pekerjaan.',
            'employment_type.in' => 'Jenis pekerjaan tidak valid.',
            'salary_min.integer' => 'Gaji minimum harus berupa angka.',
            'salary_max.integer' => 'Gaji maksimum harus berupa angka.',
            'salary_max.gte' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'status.required' => 'Pilih status lowongan.',
            'accommodations.required' => 'Pilih minimal satu akomodasi yang disediakan perusahaan.',
            'accommodations.min' => 'Pilih minimal satu akomodasi yang disediakan perusahaan.',
        ];
    }
}
