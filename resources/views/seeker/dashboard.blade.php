@extends('layouts.app')

@section('title', 'Lamaran saya')

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Lamaran saya</h1>
            <p>Pantau perkembangan status lamaran kerja dan preferensi wawancaramu.</p>
        </div>
        <a class="btn btn-dark" href="{{ route('jobs.index') }}">Cari lowongan lain</a>
    </div>

    {{-- Kartu Statistik Ringkasan (Bootstrap Grid) --}}
    <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
        <div class="col">
            <div class="stat bg-gray h-100">
                <p class="stat__label">Total lamaran</p>
                <p class="stat__value">{{ $totalApplications }}</p>
            </div>
        </div>
        <div class="col">
            <div class="stat bg-blue h-100">
                <p class="stat__label">Sedang ditinjau</p>
                <p class="stat__value">{{ ($countsByStatus['applied'] ?? 0) + ($countsByStatus['in_review'] ?? 0) }}</p>
            </div>
        </div>
        <div class="col">
            <div class="stat bg-peach h-100">
                <p class="stat__label">Tahap wawancara</p>
                <p class="stat__value">{{ $countsByStatus['interview'] ?? 0 }}</p>
            </div>
        </div>
        <div class="col">
            <div class="stat bg-mint h-100">
                <p class="stat__label">Diterima</p>
                <p class="stat__value">{{ $countsByStatus['accepted'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        {{-- Kolom Kiri: Tab Filter Status & Daftar Lamaran --}}
        <div class="col-12 col-lg-8">
            <nav aria-label="Filter status lamaran">
                <ul class="tabs">
                    <li>
                        <a
                            class="tab @if ($activeStatus === '') active @endif"
                            href="{{ route('seeker.dashboard') }}"
                            @if ($activeStatus === '') aria-current="page" @endif
                        >
                            Semua · {{ $totalApplications }}
                        </a>
                    </li>
                    @foreach (\App\Models\Application::STATUSES as $statusKey => $statusLabel)
                        <li>
                            <a
                                class="tab @if ($activeStatus === $statusKey) active @endif"
                                href="{{ route('seeker.dashboard', ['status' => $statusKey]) }}"
                                @if ($activeStatus === $statusKey) aria-current="page" @endif
                            >
                                {{ $statusLabel }} · {{ $countsByStatus[$statusKey] ?? 0 }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            @if ($applications->isEmpty())
                <div class="card">
                    <div class="empty d-flex flex-column gap-2" role="status">
                        <h2>Belum ada lamaran{{ $activeStatus ? ' dengan status '.\App\Models\Application::STATUSES[$activeStatus] : '' }}</h2>
                        <p>Temukan lowongan dari perusahaan inklusif yang menyediakan akomodasi sesuai kebutuhanmu.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if ($activeStatus !== '')
                                <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.dashboard') }}">Lihat semua lamaran</a>
                            @endif
                            <a class="btn btn-dark" href="{{ route('jobs.index') }}">Jelajahi lowongan</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($applications as $application)
                        @php
                            $job = $application->jobListing;
                            $company = $job?->company;
                        @endphp
                        <article
                            class="card {{ $application->status === 'interview' ? 'card--strong' : '' }} d-flex flex-column gap-2"
                            aria-labelledby="app-title-{{ $application->id }}"
                        >
                            <div class="d-flex flex-wrap align-items-start gap-3">
                                <span class="logo-tile bg-{{ $job?->pastel() ?? 'peach' }}" aria-hidden="true">
                                    {{ $company?->initials() ?? '?' }}
                                </span>

                                <div class="flex-grow-1 min-w-0">
                                    <h2 id="app-title-{{ $application->id }}" class="h5 mb-0">
                                        @if ($job)
                                            <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                        @else
                                            Lowongan tidak tersedia
                                        @endif
                                    </h2>
                                    <p class="text-muted mb-0">
                                        {{ $company?->name ?? '-' }}
                                        @if ($job?->location) · {{ $job->location }} @endif
                                        · Dilamar {{ $application->created_at->translatedFormat('d M Y') }}
                                    </p>
                                </div>

                                @include('partials.status-badge', ['status' => $application->status])
                            </div>

                            <div class="card__subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex flex-column gap-1">
                                    <div>
                                        <strong>Preferensi wawancara: {{ $application->interviewPreferenceLabel() }}</strong>
                                        @if (filled($application->accommodation_note))
                                            <p class="text-muted text-small mb-0">
                                                Catatan akomodasi: "{{ $application->accommodation_note }}"
                                            </p>
                                        @endif
                                    </div>
                                    <p class="text-muted text-small text-break mb-0">
                                        CV: {{ $application->cv_original_name ?: 'Dokumen CV' }}
                                        · Info akomodasi profil: {{ $application->share_accommodation ? 'Dibagikan ke perekrut' : 'Tidak dibagikan' }}
                                    </p>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <a
                                        class="btn btn--secondary btn-outline-dark"
                                        href="{{ route('applications.cv', $application) }}"
                                        aria-label="Unduh CV untuk lamaran {{ $job?->title }}"
                                    >
                                        Unduh CV
                                    </a>

                                    @if ($application->canBeWithdrawn())
                                        <form
                                            method="POST"
                                            action="{{ route('applications.destroy', $application) }}"
                                            data-confirm="Yakin ingin menarik lamaran untuk posisi {{ $job?->title }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn--danger btn-outline-danger"
                                                aria-label="Tarik lamaran {{ $job?->title }}"
                                            >
                                                Tarik lamaran
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{ $applications->links() }}
            @endif
        </div>

        {{-- Kolom Kanan: Sidebar Wawancara Terdekat & Kelengkapan Profil --}}
        <aside class="col-12 col-lg-4 d-flex flex-column gap-3" aria-label="Ringkasan wawancara dan profil">
            @if ($upcomingInterview && $upcomingInterview->jobListing)
                <section class="card card--dark d-flex flex-column gap-2" aria-labelledby="h-wawancara">
                    <h2 id="h-wawancara" class="h5 mb-0">Tahap wawancara aktif</h2>
                    <p class="mb-0 fw-bold">
                        {{ $upcomingInterview->jobListing->title }} · {{ $upcomingInterview->jobListing->company?->name }}
                    </p>
                    <p class="text-muted text-small mb-0">
                        Format pilihan: {{ $upcomingInterview->interviewPreferenceLabel() }}
                    </p>
                    <div class="mt-1">
                        <a class="btn btn--sky btn-info" href="{{ route('jobs.show', $upcomingInterview->jobListing) }}">
                            Lihat detail lowongan
                        </a>
                    </div>
                </section>
            @endif

            <section class="card d-flex flex-column gap-2" aria-labelledby="h-kelengkapan">
                <h2 id="h-kelengkapan" class="h5 mb-0">Kelengkapan profil</h2>
                <div
                    class="progress"
                    role="progressbar"
                    aria-valuenow="{{ $profileCompletion }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Kelengkapan profil {{ $profileCompletion }} persen"
                >
                    <div class="progress-bar progress__bar" style="width: {{ $profileCompletion }}%;"></div>
                </div>
                <p class="text-muted text-small mb-0">
                    <strong>{{ $profileCompletion }}%</strong> — lengkapi keahlian, pengalaman, dan kebutuhan akomodasimu agar perekrut lebih siap.
                </p>
                @if (Route::has('seeker.profile.edit'))
                    <div>
                        <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.profile.edit') }}">Kelola profil</a>
                    </div>
                @endif
            </section>

            <section class="card d-flex flex-column gap-2" aria-labelledby="h-akomodasi-saya">
                <h2 id="h-akomodasi-saya" class="h5 mb-0">Kebutuhan akomodasimu</h2>
                @if ($user->accommodations->isNotEmpty())
                    <ul class="chips">
                        @foreach ($user->accommodations as $acc)
                            <li class="chip chip--soft">
                                <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt="">
                                {{ $acc->name }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted text-small mb-0">
                        Kamu belum memilih kebutuhan akomodasi di profil.
                    </p>
                @endif
            </section>
        </aside>
    </div>
@endsection
