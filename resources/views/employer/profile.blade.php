@extends('layouts.app')

@section('title', 'Profil perusahaan')

@php
    $badge = ['pending' => 'badge--unverified', 'verified' => 'badge--verified', 'rejected' => 'badge--danger'];
    $aria = fn (string $f, bool $hint = false) => trim(($hint ? "$f-hint " : '').($errors->has($f) ? "$f-error" : ''));
    $fields = [
        // nama field => [label, tipe input, wajib, maxlength]
        'name' => ['Nama perusahaan', 'text', true, 150],
        'industry' => ['Industri', 'text', false, 100],
        'location' => ['Lokasi', 'text', false, 150],
        'website' => ['Website', 'url', false, 200],
        'legal_registration_number' => ['Nomor registrasi usaha (NIB)', 'text', false, 100],
    ];
@endphp

@section('content')
    <div class="page-head">
        <h1>Profil perusahaan</h1>
        <p>Status: <span class="badge rounded-pill {{ $badge[$company->verification_status] ?? '' }}">{{ $company->statusLabel() }}</span></p>
    </div>

    @if ($company->verification_status === 'rejected' && $company->rejection_reason)
        <div class="alert alert--warning mb-4" role="status">
            <span class="alert__icon" aria-hidden="true">!</span>
            <div class="alert__body">
                <strong>Alasan penolakan:</strong> {{ $company->rejection_reason }}<br>
                Perbaiki datanya lalu simpan untuk mengajukan ulang.
            </div>
        </div>
    @endif

    @include('partials.form-errors')

    <form class="form card" method="POST" action="{{ route('employer.profile.update') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="form-grid">
            @foreach ($fields as $field => [$label, $type, $required, $max])
                <div class="field">
                    <label class="label form-label" for="{{ $field }}">{{ $label }}
                        @if ($required) <span class="required" aria-hidden="true">*</span> @else <span class="optional">(opsional)</span> @endif
                    </label>
                    <input class="input form-control" type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $max }}"
                           value="{{ old($field, $company->{$field}) }}" @required($required)
                           @error($field) aria-invalid="true" @enderror aria-describedby="{{ $aria($field) }}">
                    @error($field) <p class="field-error invalid-feedback" id="{{ $field }}-error">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div class="field field--full">
                <label class="label form-label" for="description">Tentang perusahaan <span class="optional">(opsional)</span></label>
                <textarea class="textarea form-control" id="description" name="description" rows="5" maxlength="3000"
                          @error('description') aria-invalid="true" @enderror aria-describedby="{{ $aria('description') }}">{{ old('description', $company->description) }}</textarea>
                @error('description') <p class="field-error invalid-feedback" id="description-error">{{ $message }}</p> @enderror
            </div>

            <div class="field field--full">
                <label class="label form-label" for="legal_document">Dokumen legalitas <span class="optional">(opsional)</span></label>
                <input class="form-control" type="file" id="legal_document" name="legal_document" accept="application/pdf,.pdf"
                       @error('legal_document') aria-invalid="true" @enderror aria-describedby="{{ $aria('legal_document', true) }}">
                <p class="hint form-text" id="legal_document-hint">
                    PDF, maksimal 5 MB. Hanya bisa dilihat admin.
                    {{ $company->legal_document_path ? 'Dokumen sudah diunggah; pilih file baru untuk menggantinya.' : 'Belum ada dokumen.' }}
                </p>
                @error('legal_document') <p class="field-error invalid-feedback" id="legal_document-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
            <button type="submit" class="btn btn-dark">Simpan profil</button>
        </div>
    </form>
@endsection
