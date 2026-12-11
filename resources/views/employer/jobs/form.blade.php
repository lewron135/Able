@extends('layouts.app')

@php($editing = $job->exists)
@section('title', $editing ? 'Ubah lowongan' : 'Buat lowongan')

@section('content')
    <div class="page-head">
        <h1>{{ $editing ? 'Ubah lowongan' : 'Buat lowongan baru' }}</h1>
        <p>Cantumkan akomodasi yang benar-benar tersedia agar pelamar tahu kantormu siap menerima mereka.</p>
    </div>

    @include('partials.form-errors')

    <div class="row g-4 align-items-start">
    <div class="col-12 col-xl-8">
    <form method="POST" novalidate data-job-form
          action="{{ $editing ? route('employer.jobs.update', $job) : route('employer.jobs.store') }}"
          class="card d-flex flex-column gap-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label class="form-label label" for="title">Judul lowongan <span class="required" aria-hidden="true">*</span></label>
                <input class="form-control input @error('title') is-invalid @enderror" type="text" id="title" name="title"
                       value="{{ old('title', $job->title) }}" required maxlength="150"
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title') <p class="invalid-feedback field-error" id="title-error">{{ $message }}</p> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label label" for="category_id">Kategori <span class="optional">(opsional)</span></label>
                <select class="form-select select @error('category_id') is-invalid @enderror" id="category_id" name="category_id"
                        @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $job->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="invalid-feedback field-error" id="category_id-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label label" for="description">Deskripsi pekerjaan <span class="required" aria-hidden="true">*</span></label>
            <textarea class="form-control textarea @error('description') is-invalid @enderror" id="description" name="description" rows="6" required
                      @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $job->description) }}</textarea>
            @error('description') <p class="invalid-feedback field-error" id="description-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label label" for="requirements">Kualifikasi <span class="optional">(opsional)</span></label>
            <textarea class="form-control textarea @error('requirements') is-invalid @enderror" id="requirements" name="requirements" rows="4"
                      @error('requirements') aria-invalid="true" aria-describedby="requirements-error" @enderror>{{ old('requirements', $job->requirements) }}</textarea>
            @error('requirements') <p class="invalid-feedback field-error" id="requirements-error">{{ $message }}</p> @enderror
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label label" for="location">Lokasi <span class="required" aria-hidden="true">*</span></label>
                <input class="form-control input @error('location') is-invalid @enderror" type="text" id="location" name="location"
                       value="{{ old('location', $job->location) }}" required maxlength="150"
                       @error('location') aria-invalid="true" aria-describedby="location-error" @enderror>
                @error('location') <p class="invalid-feedback field-error" id="location-error">{{ $message }}</p> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label label" for="work_type">Tipe kerja <span class="required" aria-hidden="true">*</span></label>
                <select class="form-select select @error('work_type') is-invalid @enderror" id="work_type" name="work_type" required
                        @error('work_type') aria-invalid="true" aria-describedby="work_type-error" @enderror>
                    <option value="">Pilih tipe kerja</option>
                    @foreach (\App\Models\JobListing::WORK_TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('work_type', $job->work_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('work_type') <p class="invalid-feedback field-error" id="work_type-error">{{ $message }}</p> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label label" for="employment_type">Jenis pekerjaan <span class="required" aria-hidden="true">*</span></label>
                <select class="form-select select @error('employment_type') is-invalid @enderror" id="employment_type" name="employment_type" required
                        @error('employment_type') aria-invalid="true" aria-describedby="employment_type-error" @enderror>
                    <option value="">Pilih jenis pekerjaan</option>
                    @foreach (\App\Models\JobListing::EMPLOYMENT_TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('employment_type', $job->employment_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('employment_type') <p class="invalid-feedback field-error" id="employment_type-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label label" for="salary_min">Gaji minimum per bulan <span class="optional">(opsional, Rupiah)</span></label>
                <input class="form-control input @error('salary_min') is-invalid @enderror" type="number" min="0" step="1" inputmode="numeric" id="salary_min" name="salary_min"
                       value="{{ old('salary_min', $job->salary_min) }}"
                       @error('salary_min') aria-invalid="true" aria-describedby="salary_min-error" @enderror>
                @error('salary_min') <p class="invalid-feedback field-error" id="salary_min-error">{{ $message }}</p> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label label" for="salary_max">Gaji maksimum per bulan <span class="optional">(opsional, Rupiah)</span></label>
                <input class="form-control input @error('salary_max') is-invalid @enderror" type="number" min="0" step="1" inputmode="numeric" id="salary_max" name="salary_max"
                       value="{{ old('salary_max', $job->salary_max) }}"
                       @error('salary_max') aria-invalid="true" aria-describedby="salary_max-error" @enderror>
                @error('salary_max') <p class="invalid-feedback field-error" id="salary_max-error">{{ $message }}</p> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label label" for="status">Status <span class="required" aria-hidden="true">*</span></label>
                <select class="form-select select @error('status') is-invalid @enderror" id="status" name="status" required
                        @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                    @foreach (\App\Models\JobListing::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $job->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="invalid-feedback field-error" id="status-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <fieldset class="fieldset" id="accommodations"
                  @error('accommodations') aria-invalid="true" aria-describedby="accommodations-error" @enderror>
            <legend class="label">Akomodasi yang disediakan <span class="required" aria-hidden="true">*</span></legend>
            <p class="form-text hint" id="accommodations-hint">Pilih minimal satu. Pelamar memakai ini untuk menyaring lowongan.</p>
            <div class="chips">
                @foreach ($accommodations as $accommodation)
                    <label class="chip-check">
                        <input type="checkbox" name="accommodations[]" value="{{ $accommodation->id }}"
                               @checked(in_array($accommodation->id, $selectedAccommodations, true))>
                        {{ $accommodation->name }}
                    </label>
                @endforeach
            </div>
            @error('accommodations') <p class="invalid-feedback field-error" id="accommodations-error">{{ $message }}</p> @enderror
        </fieldset>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-dark">{{ $editing ? 'Simpan perubahan' : 'Terbitkan lowongan' }}</button>
            <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.jobs.index') }}">Batal</a>
        </div>
    </form>
    </div>
    <aside class="col-12 col-xl-4">
        @include('employer.jobs.preview')
    </aside>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/job-preview.js') }}"></script>
@endpush
