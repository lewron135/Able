@extends('layouts.app')

@php $isEdit = $category->exists; @endphp

@section('title', $isEdit ? 'Ubah kategori' : 'Tambah kategori')

@section('content')
    <div class="page-head">
        <h1>{{ $isEdit ? 'Ubah kategori' : 'Tambah kategori' }}</h1>
    </div>

    @include('partials.form-errors')

    <form class="form card" method="POST" novalidate
          action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="field">
            <label class="label form-label" for="name">Nama kategori <span class="required" aria-hidden="true">*</span></label>
            <input class="input form-control" type="text" id="name" name="name" required maxlength="100"
                   value="{{ old('name', $category->name) }}"
                   aria-describedby="name-hint{{ $errors->has('name') || $errors->has('slug') ? ' name-error' : '' }}"
                   @if ($errors->has('name') || $errors->has('slug')) aria-invalid="true" @endif>
            <p class="hint form-text" id="name-hint">Contoh: Teknologi Informasi. Slug dibuat otomatis dari nama.</p>
            @if ($errors->has('name') || $errors->has('slug'))
                <p class="field-error invalid-feedback" id="name-error">{{ $errors->first('name') ?: $errors->first('slug') }}</p>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn-dark">{{ $isEdit ? 'Simpan perubahan' : 'Tambah kategori' }}</button>
            <a class="btn btn--ghost btn-link" href="{{ route('admin.categories.index') }}">Batal</a>
        </div>
    </form>
@endsection
