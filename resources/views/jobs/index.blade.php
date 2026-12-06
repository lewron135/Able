@extends('layouts.app')

@section('title', 'Cari lowongan kerja inklusif')

@section('subheader')
    <form id="job-filter-form" method="GET" action="{{ route('jobs.index') }}" aria-label="Pencarian dan filter lowongan">
        <div class="row g-3 align-items-center filter-bar">
            <div class="col-12 col-md-6 col-lg-3 filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/search.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only visually-hidden" for="filter-q">Kata kunci posisi atau perusahaan</label>
                <input
                    type="search"
                    id="filter-q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Posisi atau perusahaan (mis. Desainer)"
                >
            </div>

            <div class="col-12 col-md-6 col-lg-3 filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/pin.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only visually-hidden" for="filter-location">Lokasi kerja</label>
                <select id="filter-location" name="location">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-lg-3 filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/case.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only visually-hidden" for="filter-category">Kategori pekerjaan</label>
                <select id="filter-category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-lg-3 filter-bar__field justify-content-between">
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex justify-content-between align-items-center gap-1">
                        <label class="text-small" for="filter-salary" style="color: var(--nav-muted);">Gaji minimum</label>
                        <strong class="text-small" id="salary-output">
                            {{ (int) request('salary_min', 0) > 0 ? 'Rp '.(int) request('salary_min').' jt+' : 'Semua gaji' }}
                        </strong>
                    </div>
                    <input
                        type="range"
                        class="form-range"
                        id="filter-salary"
                        name="salary_min"
                        min="0"
                        max="15"
                        step="1"
                        value="{{ (int) request('salary_min', 0) }}"
                        style="min-height: 24px; padding: 0; width: 100%; accent-color: var(--sky);"
                    >
                </div>
                <button type="submit" class="btn btn--sky btn-info" style="padding: .5rem 1rem; min-height: 40px;">Cari</button>
            </div>
        </div>
    </form>
@endsection

@section('content')
    <div class="row g-4 align-items-start">
        {{-- Sidebar Kiri: Kartu CTA Akomodasi + Filter --}}
        <aside class="col-12 col-lg-3 d-flex flex-column gap-3" aria-label="Filter kebutuhan akomodasi dan jadwal kerja">
            <section class="card card--dark d-flex flex-column gap-2" aria-labelledby="cta-akomodasi-title">
                <h2 id="cta-akomodasi-title" class="h5 mb-0">Kerja yang paham kebutuhanmu</h2>
                <p class="text-muted text-small mb-0">
                    Isi kebutuhan akomodasimu sekali, kami cocokkan dengan perusahaan yang siap.
                </p>
                <div class="mt-1">
                    @if (auth()->check() && auth()->user()->isSeeker() && Route::has('seeker.profile.edit'))
                        <a class="btn btn--sky btn-info" href="{{ route('seeker.profile.edit') }}">Atur akomodasi</a>
                    @elseif (! auth()->check() && Route::has('register'))
                        <a class="btn btn--sky btn-info" href="{{ route('register') }}">Atur akomodasi</a>
                    @else
                        <a class="btn btn--sky btn-info" href="#filter-akomodasi">Atur akomodasi</a>
                    @endif
                </div>
            </section>

            <div class="card d-flex flex-column gap-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Filter</h2>
                    <a class="link text-small" href="{{ route('jobs.index') }}">Reset</a>
                </div>

                <fieldset class="fieldset" id="filter-akomodasi">
                    <legend class="text-small text-muted mb-2">Akomodasi yang kamu butuhkan</legend>
                    <div>
                        @foreach ($accommodations as $accommodation)
                            <label class="form-check check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="accommodations[]"
                                    value="{{ $accommodation->id }}"
                                    form="job-filter-form"
                                    @checked(in_array($accommodation->id, $selectedAccommodations, true))
                                >
                                <span class="form-check-label">{{ $accommodation->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <hr class="my-0" style="border-top: 1px solid var(--line); opacity: 1;">

                <fieldset class="fieldset">
                    <legend class="text-small text-muted mb-2">Jadwal kerja</legend>
                    <div>
                        @foreach (\App\Models\JobListing::EMPLOYMENT_TYPES as $value => $label)
                            <label class="form-check check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="employment_type[]"
                                    value="{{ $value }}"
                                    form="job-filter-form"
                                    @checked(in_array($value, $employmentTypes, true))
                                >
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <hr class="my-0" style="border-top: 1px solid var(--line); opacity: 1;">

                <fieldset class="fieldset">
                    <legend class="text-small text-muted mb-2">Tipe kerja</legend>
                    <div>
                        @foreach (\App\Models\JobListing::WORK_TYPES as $value => $label)
                            <label class="form-check check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="work_type[]"
                                    value="{{ $value }}"
                                    form="job-filter-form"
                                    @checked(in_array($value, $workTypes, true))
                                >
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button type="submit" form="job-filter-form" class="btn btn-dark w-100 btn--block">Terapkan filter</button>
            </div>
        </aside>

        {{-- Konten Utama: Daftar Lowongan --}}
        <section class="col-12 col-lg-9" aria-labelledby="heading-rekomendasi">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <h1 id="heading-rekomendasi" class="h3 mb-0">Rekomendasi lowongan</h1>
                    <span class="count-pill" aria-label="{{ $jobs->total() }} lowongan ditemukan">{{ $jobs->total() }}</span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label class="text-muted text-small mb-0" for="sort-select">Urutkan:</label>
                    <select
                        class="form-select select"
                        id="sort-select"
                        name="sort"
                        form="job-filter-form"
                        style="width: auto; min-height: 40px; padding-block: .375rem;"
                        onchange="document.getElementById('job-filter-form').submit()"
                    >
                        <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                        <option value="salary_high" @selected($sort === 'salary_high')>Gaji tertinggi</option>
                        <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                    </select>
                </div>
            </div>

            @if ($jobs->isEmpty())
                <div class="empty d-flex flex-column gap-2" role="status">
                    <h2>Tidak ada lowongan yang cocok</h2>
                    <p>Coba kurangi filter akomodasi atau gunakan kata kunci pencarian yang lebih umum.</p>
                    <div>
                        <a class="btn btn-dark" href="{{ route('jobs.index') }}">Reset semua filter</a>
                    </div>
                </div>
            @else
                <ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 list-unstyled mb-0">
                    @foreach ($jobs as $job)
                        <li class="col">
                            @include('partials.job-card', ['job' => $job])
                        </li>
                    @endforeach
                </ul>

                {{ $jobs->links() }}
            @endif
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var salaryRange = document.getElementById('filter-salary');
        var salaryOutput = document.getElementById('salary-output');
        if (salaryRange && salaryOutput) {
            salaryRange.addEventListener('input', function () {
                var val = parseInt(salaryRange.value, 10) || 0;
                salaryOutput.textContent = val > 0 ? 'Rp ' + val + ' jt+' : 'Semua gaji';
            });
        }

        document.querySelectorAll('[data-bookmark]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var pressed = btn.getAttribute('aria-pressed') === 'true';
                btn.setAttribute('aria-pressed', pressed ? 'false' : 'true');
            });
        });
    })();
</script>
@endpush
