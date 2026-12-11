@extends('layouts.app')

@section('title', 'Detail perusahaan')

@php
    $badge = ['pending' => 'badge--unverified', 'verified' => 'badge--verified', 'rejected' => 'badge--danger'];
@endphp

@section('content')
    <p><a href="{{ route('admin.companies.index') }}">← Kembali ke daftar perusahaan</a></p>

    <div class="page-head d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1>{{ $company->name }}</h1>
            <p>Status: <span class="badge {{ $badge[$company->verification_status] ?? '' }}">{{ $company->statusLabel() }}</span></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7 d-flex flex-column gap-4">
            <section class="card" aria-labelledby="h-info">
                <h2 id="h-info" class="h4">Data perusahaan</h2>
                <dl class="mb-0">
                    <dt>Industri</dt><dd>{{ $company->industry ?: '-' }}</dd>
                    <dt>Lokasi</dt><dd>{{ $company->location ?: '-' }}</dd>
                    <dt>Situs web</dt><dd>{{ $company->website ?: '-' }}</dd>
                    <dt>Deskripsi</dt><dd>{!! nl2br(e($company->description ?: '-')) !!}</dd>
                    <dt>Akun pendaftar</dt><dd>{{ $company->user?->name }} ({{ $company->user?->email }})</dd>
                    <dt>Mendaftar</dt><dd>{{ $company->created_at->translatedFormat('d F Y') }}</dd>
                    <dt>Jumlah lowongan</dt><dd class="mb-0">{{ $company->job_listings_count }}</dd>
                </dl>
            </section>

            <section class="card" aria-labelledby="h-legal">
                <h2 id="h-legal" class="h4">Dokumen legalitas</h2>
                <p><strong>Nomor registrasi (NIB/SIUP):</strong> {{ $company->legal_registration_number ?: 'Belum diisi' }}</p>
                @if ($company->legal_document_path)
                    <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.companies.document', $company) }}">Unduh dokumen legalitas</a>
                @else
                    <p class="mb-0">Perusahaan belum mengunggah dokumen legalitas.</p>
                @endif
            </section>

            @if ($company->verification_status === 'rejected' && $company->rejection_reason)
                <section class="alert alert--error alert-danger" aria-labelledby="h-alasan">
                    <div class="alert__body">
                        <h2 id="h-alasan" class="h6">Alasan penolakan</h2>
                        <p class="mb-0">{{ $company->rejection_reason }}</p>
                    </div>
                </section>
            @endif
        </div>

        <div class="col-12 col-lg-5">
            <section class="card" aria-labelledby="h-aksi">
                <h2 id="h-aksi" class="h4">Keputusan verifikasi</h2>

                @include('partials.form-errors')

                @if ($company->verification_status !== 'verified')
                    <form method="POST" action="{{ route('admin.companies.verify', $company) }}" class="mb-4"
                          onsubmit="return confirm('Verifikasi perusahaan ini?')">
                        @csrf @method('PATCH')
                        <button class="btn btn--primary btn-dark btn--block" type="submit">Setujui &amp; verifikasi</button>
                    </form>
                @else
                    <p>Diverifikasi pada {{ $company->verified_at?->translatedFormat('d F Y') }}.</p>
                @endif

                <form method="POST" action="{{ route('admin.companies.reject', $company) }}" class="form" novalidate>
                    @csrf @method('PATCH')
                    <fieldset class="fieldset">
                        <legend>{{ $company->verification_status === 'verified' ? 'Cabut verifikasi / tolak' : 'Tolak perusahaan' }}</legend>
                        <div class="field mt-2">
                            <label class="label form-label" for="rejection_reason">Alasan penolakan <span class="required" aria-hidden="true">*</span></label>
                            <textarea class="textarea form-control" id="rejection_reason" name="rejection_reason" rows="4" required maxlength="1000"
                                      aria-describedby="reason-hint{{ $errors->has('rejection_reason') ? ' rejection_reason-error' : '' }}"
                                      @error('rejection_reason') aria-invalid="true" @enderror>{{ old('rejection_reason') }}</textarea>
                            <p class="hint form-text" id="reason-hint">Minimal 10 karakter. Alasan ini ditampilkan kepada perusahaan.</p>
                            @error('rejection_reason') <p class="field-error invalid-feedback" id="rejection_reason-error">{{ $message }}</p> @enderror
                        </div>
                    </fieldset>
                    <button class="btn btn--danger btn-outline-danger" type="submit">Tolak perusahaan</button>
                </form>
            </section>
        </div>
    </div>
@endsection
