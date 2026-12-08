@extends('layouts.app')

@php
    $isEdit = $education->exists;
    $aria = fn (string $f, bool $hint = false) => trim(($hint ? "$f-hint " : '').($errors->has($f) ? "$f-error" : ''));
@endphp

@section('title', $isEdit ? 'Ubah riwayat pendidikan' : 'Tambah riwayat pendidikan')

@section('content')
    <div class="page-head">
        <h1>{{ $isEdit ? 'Ubah riwayat pendidikan' : 'Tambah riwayat pendidikan' }}</h1>
        <p>Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.</p>
    </div>

    @include('partials.form-errors')

    <form class="form card" method="POST" novalidate
          action="{{ $isEdit ? route('seeker.educations.update', $education) : route('seeker.educations.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <fieldset class="fieldset">
            <legend class="h4">Institusi</legend>
            <div class="form-grid mt-2">
                <div class="field field--full">
                    <label class="label form-label" for="institution">Nama institusi <span class="required" aria-hidden="true">*</span></label>
                    <input class="input form-control" type="text" id="institution" name="institution" required
                           value="{{ old('institution', $education->institution) }}"
                           @error('institution') aria-invalid="true" @enderror aria-describedby="{{ $aria('institution') }}">
                    @error('institution') <p class="field-error invalid-feedback" id="institution-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="degree">Jenjang <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="text" id="degree" name="degree"
                           value="{{ old('degree', $education->degree) }}"
                           @error('degree') aria-invalid="true" @enderror aria-describedby="{{ $aria('degree', true) }}">
                    <p class="hint form-text" id="degree-hint">Contoh: S1, D3, SMA/SMK.</p>
                    @error('degree') <p class="field-error invalid-feedback" id="degree-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="field_of_study">Jurusan <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="text" id="field_of_study" name="field_of_study"
                           value="{{ old('field_of_study', $education->field_of_study) }}"
                           @error('field_of_study') aria-invalid="true" @enderror aria-describedby="{{ $aria('field_of_study') }}">
                    @error('field_of_study') <p class="field-error invalid-feedback" id="field_of_study-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="fieldset">
            <legend class="h4">Tahun</legend>
            <div class="form-grid mt-2">
                <div class="field">
                    <label class="label form-label" for="start_year">Tahun mulai <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="number" id="start_year" name="start_year" min="1950" inputmode="numeric"
                           value="{{ old('start_year', $education->start_year) }}"
                           @error('start_year') aria-invalid="true" @enderror aria-describedby="{{ $aria('start_year') }}">
                    @error('start_year') <p class="field-error invalid-feedback" id="start_year-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="end_year">Tahun selesai <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="number" id="end_year" name="end_year" min="1950" inputmode="numeric"
                           value="{{ old('end_year', $education->end_year) }}"
                           @error('end_year') aria-invalid="true" @enderror aria-describedby="{{ $aria('end_year', true) }}">
                    <p class="hint form-text" id="end_year-hint">Kosongkan bila masih menempuh pendidikan.</p>
                    @error('end_year') <p class="field-error invalid-feedback" id="end_year-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn-dark">{{ $isEdit ? 'Simpan perubahan' : 'Tambah pendidikan' }}</button>
            <a class="btn btn--ghost btn-link" href="{{ route('seeker.profile.show') }}">Batal</a>
        </div>
    </form>
@endsection
