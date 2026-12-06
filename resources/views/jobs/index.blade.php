@extends('layouts.app')

@section('title', 'Cari lowongan kerja inklusif')

@section('subheader')
    <form id="job-filter-form" method="GET" action="{{ route('jobs.index') }}" aria-label="Pencarian dan filter lowongan">
        <div class="filter-bar">
            <div class="filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/search.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only" for="filter-q">Kata kunci posisi atau perusahaan</label>
                <input
                    type="search"
                    id="filter-q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Posisi atau perusahaan (mis. Desainer)"
                >
            </div>

            <div class="filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/pin.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only" for="filter-location">Lokasi kerja</label>
                <select id="filter-location" name="location">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-bar__field">
                <span class="filter-bar__icon" aria-hidden="true">
                    <img src="{{ asset('img/icons/case.svg') }}" width="18" height="18" alt="">
                </span>
                <label class="sr-only" for="filter-category">Kategori pekerjaan</label>
                <select id="filter-category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-bar__field" style="justify-content: space-between;">
                <div style="flex: 1 1 auto; min-width: 0;">
                    <div class="row row--between" style="gap: .25rem;">
                        <label class="text-small" for="filter-salary" style="color: var(--nav-muted);">Gaji minimum</label>
                        <strong class="text-small" id="salary-output">
                            {{ (int) request('salary_min', 0) > 0 ? 'Rp '.(int) request('salary_min').' jt+' : 'Semua gaji' }}
                        </strong>
                    </div>
                    <input
                        type="range"
                        id="filter-salary"
                        name="salary_min"
                        min="0"
                        max="15"
                        step="1"
                        value="{{ (int) request('salary_min', 0) }}"
                        style="min-height: 24px; padding: 0; width: 100%; accent-color: var(--sky);"
                    >
                </div>
                <button type="submit" class="btn btn--sky" style="padding: .5rem 1rem; min-height: 40px;">Cari</button>
            </div>
        </div>
    </form>
@endsection

@section('content')
    <div class="layout-sidebar">
        {{-- Sidebar Kiri: Kartu CTA Akomodasi + Filter --}}
        <aside class="stack" aria-label="Filter kebutuhan akomodasi dan jadwal kerja">
            <section class="card card--dark stack stack--sm" aria-labelledby="cta-akomodasi-title">
                <h2 id="cta-akomodasi-title" style="font-size: 1.25rem; margin: 0;">Kerja yang paham kebutuhanmu</h2>
                <p class="text-muted text-small" style="margin: 0;">
                    Isi kebutuhan akomodasimu sekali, kami cocokkan dengan perusahaan yang siap.
                </p>
                <div style="margin-top: .25rem;">
                    @if (auth()->check() && auth()->user()->isSeeker() && Route::has('seeker.profile.edit'))
                        <a class="btn btn--sky" href="{{ route('seeker.profile.edit') }}">Atur akomodasi</a>
                    @elseif (! auth()->check() && Route::has('register'))
                        <a class="btn btn--sky" href="{{ route('register') }}">Atur akomodasi</a>
                    @else
                        <a class="btn btn--sky" href="#filter-akomodasi">Atur akomodasi</a>
                    @endif
                </div>
            </section>

            <div class="card stack">
                <div class="row row--between">
                    <h2 style="font-size: 1.125rem; margin: 0;">Filter</h2>
                    <a class="link text-small" href="{{ route('jobs.index') }}">Reset</a>
                </div>

                <fieldset class="fieldset" id="filter-akomodasi">
                    <legend class="text-small text-muted" style="margin-bottom: .5rem;">Akomodasi yang kamu butuhkan</legend>
                    <div>
                        @foreach ($accommodations as $accommodation)
                            <label class="check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    type="checkbox"
                                    name="accommodations[]"
                                    value="{{ $accommodation->id }}"
                                    form="job-filter-form"
                                    @checked(in_array($accommodation->id, $selectedAccommodations, true))
                                >
                                <span>{{ $accommodation->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <hr style="border: 0; border-top: 1px solid var(--line); margin: 0;">

                <fieldset class="fieldset">
                    <legend class="text-small text-muted" style="margin-bottom: .5rem;">Jadwal kerja</legend>
                    <div>
                        @foreach (\App\Models\JobListing::EMPLOYMENT_TYPES as $value => $label)
                            <label class="check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    type="checkbox"
                                    name="employment_type[]"
                                    value="{{ $value }}"
                                    form="job-filter-form"
                                    @checked(in_array($value, $employmentTypes, true))
                                >
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <hr style="border: 0; border-top: 1px solid var(--line); margin: 0;">

                <fieldset class="fieldset">
                    <legend class="text-small text-muted" style="margin-bottom: .5rem;">Tipe kerja</legend>
                    <div>
                        @foreach (\App\Models\JobListing::WORK_TYPES as $value => $label)
                            <label class="check" style="padding-block: .375rem; min-height: 38px;">
                                <input
                                    type="checkbox"
                                    name="work_type[]"
                                    value="{{ $value }}"
                                    form="job-filter-form"
                                    @checked(in_array($value, $workTypes, true))
                                >
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button type="submit" form="job-filter-form" class="btn btn--block">Terapkan filter</button>
            </div>
        </aside>

        {{-- Konten Utama: Daftar Lowongan --}}
        <section aria-labelledby="heading-rekomendasi">
            <div class="row row--between" style="margin-bottom: 1.25rem;">
                <div class="row" style="gap: .625rem;">
                    <h1 id="heading-rekomendasi" style="font-size: 1.75rem; margin: 0;">Rekomendasi lowongan</h1>
                    <span class="count-pill" aria-label="{{ $jobs->total() }} lowongan ditemukan">{{ $jobs->total() }}</span>
                </div>

                <div class="row" style="gap: .5rem;">
                    <label class="text-muted text-small" for="sort-select">Urutkan:</label>
                    <select
                        class="select"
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
                <div class="empty stack stack--sm" role="status">
                    <h2>Tidak ada lowongan yang cocok</h2>
                    <p>Coba kurangi filter akomodasi atau gunakan kata kunci pencarian yang lebih umum.</p>
                    <div>
                        <a class="btn" href="{{ route('jobs.index') }}">Reset semua filter</a>
                    </div>
                </div>
            @else
                <ul class="grid-cards" style="list-style: none; padding: 0; margin: 0;">
                    @foreach ($jobs as $job)
                        <li>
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
