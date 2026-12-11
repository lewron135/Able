@extends('layouts.app')

@php
    $isEdit = $experience->exists;
    $aria = fn (string $f, bool $hint = false) => trim(($hint ? "$f-hint " : '').($errors->has($f) ? "$f-error" : ''));
    $current = old('is_current', $isEdit ? $experience->end_date === null : false);
@endphp

@section('title', $isEdit ? 'Ubah pengalaman kerja' : 'Tambah pengalaman kerja')

@section('content')
    <div class="page-head">
        <h1>{{ $isEdit ? 'Ubah pengalaman kerja' : 'Tambah pengalaman kerja' }}</h1>
        <p>Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.</p>
    </div>

    @include('partials.form-errors')

    <form class="form card" method="POST" novalidate
          action="{{ $isEdit ? route('seeker.experiences.update', $experience) : route('seeker.experiences.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <fieldset class="fieldset">
            <legend class="h4">Detail pekerjaan</legend>
            <div class="form-grid mt-2">
                <div class="field">
                    <label class="label form-label" for="title">Posisi <span class="required" aria-hidden="true">*</span></label>
                    <input class="input form-control" type="text" id="title" name="title" required
                           value="{{ old('title', $experience->title) }}"
                           @error('title') aria-invalid="true" @enderror aria-describedby="{{ $aria('title') }}">
                    @error('title') <p class="field-error invalid-feedback" id="title-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="company_name">Perusahaan <span class="required" aria-hidden="true">*</span></label>
                    <input class="input form-control" type="text" id="company_name" name="company_name" required
                           value="{{ old('company_name', $experience->company_name) }}"
                           @error('company_name') aria-invalid="true" @enderror aria-describedby="{{ $aria('company_name') }}">
                    @error('company_name') <p class="field-error invalid-feedback" id="company_name-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="fieldset">
            <legend class="h4">Periode</legend>
            <div class="form-grid mt-2">
                <div class="field">
                    <label class="label form-label" for="start_date">Tanggal mulai <span class="required" aria-hidden="true">*</span></label>
                    <input class="input form-control" type="date" id="start_date" name="start_date" required
                           value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}"
                           @error('start_date') aria-invalid="true" @enderror aria-describedby="{{ $aria('start_date') }}">
                    @error('start_date') <p class="field-error invalid-feedback" id="start_date-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="end_date">Tanggal selesai</label>
                    <input class="input form-control" type="date" id="end_date" name="end_date"
                           value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}"
                           @error('end_date') aria-invalid="true" @enderror aria-describedby="{{ $aria('end_date', true) }}">
                    <p class="hint form-text" id="end_date-hint">Kosongkan bila masih bekerja di sini.</p>
                    @error('end_date') <p class="field-error invalid-feedback" id="end_date-error">{{ $message }}</p> @enderror
                </div>
                <div class="field field--full">
                    <div class="check form-check">
                        <input class="form-check-input" type="checkbox" id="is_current" name="is_current" value="1" @checked($current)>
                        <label class="form-check-label" for="is_current">Saya masih bekerja di sini</label>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="field">
            <label class="label form-label" for="description">Deskripsi <span class="optional">(opsional)</span></label>
            <textarea class="textarea form-control" id="description" name="description" rows="5" maxlength="2000"
                      @error('description') aria-invalid="true" @enderror aria-describedby="{{ $aria('description') }}">{{ old('description', $experience->description) }}</textarea>
            @error('description') <p class="field-error invalid-feedback" id="description-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn-dark">{{ $isEdit ? 'Simpan perubahan' : 'Tambah pengalaman' }}</button>
            <a class="btn btn--ghost btn-link" href="{{ route('seeker.profile.show') }}">Batal</a>
        </div>
    </form>
@endsection
