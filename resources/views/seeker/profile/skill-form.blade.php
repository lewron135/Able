@extends('layouts.app')

@section('title', 'Ubah keahlian')

@section('content')
    <div class="page-head">
        <h1>Ubah keahlian</h1>
    </div>

    @include('partials.form-errors')

    <form class="form card" method="POST" action="{{ route('seeker.skills.update', $index) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="field">
            <label class="label form-label" for="skill">Keahlian <span class="required" aria-hidden="true">*</span></label>
            <input class="input form-control" type="text" id="skill" name="skill" required maxlength="60"
                   value="{{ old('skill', $skill) }}" aria-describedby="skill-hint{{ $errors->has('skill') ? ' skill-error' : '' }}"
                   @error('skill') aria-invalid="true" @enderror>
            <p class="hint form-text" id="skill-hint">Satu keahlian saja, tanpa tanda koma.</p>
            @error('skill') <p class="field-error invalid-feedback" id="skill-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn-dark">Simpan perubahan</button>
            <a class="btn btn--ghost btn-link" href="{{ route('seeker.profile.show') }}">Batal</a>
        </div>
    </form>
@endsection
