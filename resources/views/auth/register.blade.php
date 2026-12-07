@extends('layouts.app')

@section('title', 'Daftar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@php
    $role = old('role', request('peran') === 'perusahaan' ? 'employer' : 'seeker');
@endphp

@section('content')
    <div class="auth">
        <div class="auth__decor" aria-hidden="true"><span></span><span></span><span></span></div>

        <section class="auth__card" aria-labelledby="judul-daftar">
            <div class="auth__head">
                <div class="auth__logo" aria-hidden="true">{{ mb_substr(trim(config('app.name'), '[] '), 0, 1) }}</div>
                <div>
                    <h1 id="judul-daftar">Buat akun {{ config('app.name') }}</h1>
                    <p>Gratis, dan hanya butuh sekitar 2 menit.</p>
                </div>
            </div>

            <div class="auth__note">
                <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg>
                <span>Info disabilitas <strong>tidak wajib</strong> diisi. Nanti kamu yang atur siapa yang boleh melihatnya.</span>
            </div>

            @include('partials.form-errors')

            <form class="form" method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <fieldset class="fieldset">
                    <legend>Saya mendaftar sebagai</legend>
                    <div class="role-cards">
                        <label class="role-card role-card--seeker">
                            <input type="radio" name="role" value="seeker" @checked($role === 'seeker')>
                            <span class="role-card__icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            </span>
                            <span class="role-card__text">
                                <span class="role-card__title">Pelamar kerja</span>
                                <span>Saya mencari pekerjaan</span>
                            </span>
                            <span class="role-card__badge" aria-hidden="true">Dipilih</span>
                        </label>
                        <label class="role-card role-card--employer">
                            <input type="radio" name="role" value="employer" @checked($role === 'employer')>
                            <span class="role-card__icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M10 21v-4h4v4"/></svg>
                            </span>
                            <span class="role-card__text">
                                <span class="role-card__title">Perusahaan</span>
                                <span>Saya ingin memasang lowongan</span>
                            </span>
                            <span class="role-card__badge" aria-hidden="true">Dipilih</span>
                        </label>
                    </div>
                    @error('role')
                        <p class="field-error" id="role-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Hanya untuk perusahaan. Disembunyikan oleh public/js/auth.js jika memilih pelamar. --}}
                <div class="field" id="company-field">
                    <label class="label" for="company_name">
                        Nama perusahaan <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        class="input"
                        type="text"
                        id="company_name"
                        name="company_name"
                        value="{{ old('company_name') }}"
                        autocomplete="organization"
                        @error('company_name') aria-invalid="true" aria-describedby="company_name-hint company_name-error" @else aria-describedby="company_name-hint" @enderror
                    >
                    <p class="hint text-small" id="company_name-hint">Perusahaan diverifikasi admin sebelum lowongannya tampil.</p>
                    @error('company_name')
                        <p class="field-error" id="company_name-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="name">
                        Nama lengkap <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        class="input"
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                    >
                    @error('name')
                        <p class="field-error" id="name-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="email">
                        Email <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        class="input"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                    @error('email')
                        <p class="field-error" id="email-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="phone">
                        Nomor telepon <span class="optional">(opsional)</span>
                    </label>
                    <input
                        class="input"
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        autocomplete="tel"
                        @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                    >
                    @error('phone')
                        <p class="field-error" id="phone-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">
                        Password <span class="required" aria-hidden="true">*</span>
                    </label>
                    <div class="pw-field">
                        <input
                            class="input"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="new-password"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-rules password-error" @else aria-describedby="password-rules" @enderror
                        >
                        @include('auth.partials.password-toggle', ['target' => 'password'])
                    </div>
                    <ul class="pw-rules" id="password-rules" aria-label="Syarat password">
                        <li data-rule="length" data-ok="false"><span class="pw-rules__dot" aria-hidden="true"></span>Minimal 8 karakter <span class="pw-rules__status">— belum</span></li>
                        <li data-rule="match" data-ok="false"><span class="pw-rules__dot" aria-hidden="true"></span>Password diulang sama <span class="pw-rules__status">— belum</span></li>
                    </ul>
                    @error('password')
                        <p class="field-error" id="password-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="password_confirmation">
                        Ulangi password <span class="required" aria-hidden="true">*</span>
                    </label>
                    <div class="pw-field">
                        <input
                            class="input"
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                        >
                        @include('auth.partials.password-toggle', ['target' => 'password_confirmation'])
                    </div>
                </div>

                {{-- Honeypot anti-bot: pengguna tidak melihat kolom ini, hanya bot yang mengisinya --}}
                <div class="hp-field" aria-hidden="true">
                    <label for="situs_web">Jangan isi kolom ini</label>
                    <input type="text" id="situs_web" name="situs_web" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="btn btn--block btn--lg">Buat akun</button>
            </form>

            <hr class="auth__divider">

            <div class="auth__alt">
                <p>Sudah punya akun?</p>
                <a class="btn btn--secondary btn--block btn--lg" href="{{ route('login') }}">Masuk</a>
            </div>

            <p class="auth__help">Butuh bantuan mengisi? Hubungi admin {{ config('app.name') }}.</p>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
