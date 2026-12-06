<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isSeeker();
    }

    public function rules(): array
    {
        return [
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'interview_preference' => [
                'required',
                Rule::in(array_keys(Application::INTERVIEW_PREFERENCES)),
            ],
            'accommodation_note' => ['nullable', 'string', 'max:1000'],
            'share_accommodation' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'cv.required' => 'CV atau portofolio wajib diunggah.',
            'cv.file' => 'File CV tidak valid.',
            'cv.mimes' => 'CV harus berupa file PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran file CV maksimal 5 MB.',
            'interview_preference.required' => 'Pilih format wawancara yang kamu inginkan.',
            'interview_preference.in' => 'Pilihan format wawancara tidak valid.',
            'accommodation_note.max' => 'Catatan akomodasi maksimal 1000 karakter.',
            'cover_letter.max' => 'Surat pengantar maksimal 2000 karakter.',
        ];
    }
}
