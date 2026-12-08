@extends('layouts.app')

@section('title', 'Ubah profil')

@php
    // Atribut aksesibilitas per field: aria-invalid + aria-describedby (hint + error)
    $aria = fn (string $f, bool $hint = false) => trim(($hint ? "$f-hint " : '').($errors->has($f) ? "$f-error" : ''));
@endphp

@section('content')
    <div class="page-head">
        <h1>Ubah profil</h1>
        <p>Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.</p>
    </div>

    @include('partials.form-errors')

    <form class="form card" method="POST" action="{{ route('seeker.profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <fieldset class="fieldset">
            <legend class="h4">Biodata</legend>
            <div class="form-grid mt-2">
                <div class="field">
                    <label class="label form-label" for="name">Nama lengkap <span class="required" aria-hidden="true">*</span></label>
                    <input class="input form-control" type="text" id="name" name="name" required autocomplete="name"
                           value="{{ old('name', $user->name) }}"
                           @error('name') aria-invalid="true" @enderror aria-describedby="{{ $aria('name') }}">
                    @error('name') <p class="field-error invalid-feedback" id="name-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="phone">Nomor telepon <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="tel" id="phone" name="phone" autocomplete="tel"
                           value="{{ old('phone', $user->phone) }}"
                           @error('phone') aria-invalid="true" @enderror aria-describedby="{{ $aria('phone') }}">
                    @error('phone') <p class="field-error invalid-feedback" id="phone-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="headline">Posisi yang dicari <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="text" id="headline" name="headline"
                           value="{{ old('headline', $profile->headline) }}"
                           @error('headline') aria-invalid="true" @enderror aria-describedby="{{ $aria('headline', true) }}">
                    <p class="hint form-text" id="headline-hint">Contoh: UI/UX Designer.</p>
                    @error('headline') <p class="field-error invalid-feedback" id="headline-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="label form-label" for="location">Lokasi <span class="optional">(opsional)</span></label>
                    <input class="input form-control" type="text" id="location" name="location" autocomplete="address-level2"
                           value="{{ old('location', $profile->location) }}"
                           @error('location') aria-invalid="true" @enderror aria-describedby="{{ $aria('location', true) }}">
                    <p class="hint form-text" id="location-hint">Kota tempat tinggal, atau tulis "Remote".</p>
                    @error('location') <p class="field-error invalid-feedback" id="location-error">{{ $message }}</p> @enderror
                </div>
                <div class="field field--full">
                    <label class="label form-label" for="about">Ringkasan diri <span class="optional">(opsional)</span></label>
                    <textarea class="textarea form-control" id="about" name="about" rows="5" maxlength="2000"
                              @error('about') aria-invalid="true" @enderror aria-describedby="{{ $aria('about', true) }}">{{ old('about', $profile->about) }}</textarea>
                    <p class="hint form-text" id="about-hint">Ceritakan singkat tentang dirimu dan tujuan kariermu (maksimal 2000 karakter).</p>
                    @error('about') <p class="field-error invalid-feedback" id="about-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="fieldset">
            <legend class="h4">Akomodasi &amp; disabilitas <span class="optional fs-6 fw-normal">(opsional)</span></legend>
            <p class="hint form-text" id="disability-intro">Bagian ini boleh dikosongkan. Kamu yang menentukan siapa yang boleh melihatnya.</p>

            <div class="field mt-2">
                <label class="label form-label" for="disability_type">Jenis disabilitas</label>
                <input class="input form-control" type="text" id="disability_type" name="disability_type"
                       value="{{ old('disability_type', $profile->disability_type) }}"
                       @error('disability_type') aria-invalid="true" @enderror aria-describedby="{{ $aria('disability_type', true) }}">
                <p class="hint form-text" id="disability_type-hint">Contoh: Tuli / gangguan pendengaran, Disabilitas netra, Disabilitas daksa.</p>
                @error('disability_type') <p class="field-error invalid-feedback" id="disability_type-error">{{ $message }}</p> @enderror
            </div>

            <fieldset class="fieldset mt-3" aria-describedby="acc-hint{{ $errors->has('accommodations') || $errors->has('accommodations.*') ? ' accommodations-error' : '' }}">
                <legend>Kebutuhan akomodasi kerja</legend>
                <p class="hint form-text" id="acc-hint">Pilih semua yang kamu butuhkan.</p>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($accommodations as $acc)
                        <label class="chip-check" for="acc-{{ $acc->id }}">
                            <input type="checkbox" id="acc-{{ $acc->id }}" name="accommodations[]" value="{{ $acc->id }}"
                                   @checked(in_array($acc->id, $selectedAccommodations))>
                            <span>{{ $acc->name }}</span>
                        </label>
                    @endforeach
                </div>
                @if ($errors->has('accommodations') || $errors->has('accommodations.*'))
                    <p class="field-error invalid-feedback" id="accommodations-error">{{ $errors->first('accommodations') ?: $errors->first('accommodations.*') }}</p>
                @endif
            </fieldset>

            <fieldset class="fieldset mt-3" aria-describedby="vis-hint{{ $errors->has('disability_visibility') ? ' disability_visibility-error' : '' }}">
                <legend>Siapa yang boleh melihat info disabilitas &amp; akomodasimu?</legend>
                <p class="hint form-text" id="vis-hint">Pilih "Disembunyikan" bila kamu tidak ingin informasi ini terlihat oleh perusahaan.</p>
                @foreach (\App\Models\SeekerProfile::VISIBILITY as $value => $label)
                    <div class="check form-check">
                        <input class="form-check-input" type="radio" id="visibility-{{ $value }}" name="disability_visibility" value="{{ $value }}"
                               @checked(old('disability_visibility', $profile->disability_visibility ?? 'applied') === $value)>
                        <label class="form-check-label" for="visibility-{{ $value }}">{{ $label }}</label>
                    </div>
                @endforeach
                @error('disability_visibility') <p class="field-error invalid-feedback" id="disability_visibility-error">{{ $message }}</p> @enderror
            </fieldset>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn-dark">Simpan profil</button>
            <a class="btn btn--ghost btn-link" href="{{ route('seeker.profile.show') }}">Batal</a>
        </div>
    </form>
@endsection
