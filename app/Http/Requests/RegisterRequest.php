<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Form daftar hanya untuk tamu (dibatasi middleware 'guest' di route).
        return true;
    }

    public function rules(): array
    {
        return [
            // Admin tidak bisa daftar sendiri, hanya pelamar atau perusahaan.
            'role' => ['required', Rule::in([User::ROLE_SEEKER, User::ROLE_EMPLOYER])],
            // Urutan aturan = urutan kolom di form, supaya ringkasan error juga berurutan.
            'company_name' => ['required_if:role,'.User::ROLE_EMPLOYER, 'nullable', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // Honeypot anti-bot: kolom tersembunyi yang harus tetap kosong.
            'situs_web' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Pilih daftar sebagai pelamar atau perusahaan.',
            'role.in' => 'Pilihan peran tidak valid.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'company_name.required_if' => 'Nama perusahaan wajib diisi jika daftar sebagai perusahaan.',
            'company_name.max' => 'Nama perusahaan maksimal 150 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'situs_web.prohibited' => 'Pendaftaran tidak dapat diproses. Silakan coba lagi.',
        ];
    }
}
