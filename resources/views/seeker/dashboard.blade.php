@extends('layouts.app')

@section('title', 'Lamaran saya')

@section('content')
    <div class="page-head row row--between">
        <div>
            <h1>Lamaran saya</h1>
            <p>Pantau perkembangan status lamaran kerja dan preferensi wawancaramu.</p>
        </div>
        <a class="btn" href="{{ route('jobs.index') }}">Cari lowongan lain</a>
    </div>

    {{-- Kartu Statistik Ringkasan --}}
    <div class="grid-stats" style="margin-bottom: 1.5rem;">
        <div class="stat bg-gray">
            <p class="stat__label">Total lamaran</p>
            <p class="stat__value">{{ $totalApplications }}</p>
        </div>
        <div class="stat bg-blue">
            <p class="stat__label">Sedang ditinjau</p>
            <p class="stat__value">{{ ($countsByStatus['applied'] ?? 0) + ($countsByStatus['in_review'] ?? 0) }}</p>
        </div>
        <div class="stat bg-peach">
            <p class="stat__label">Tahap wawancara</p>
            <p class="stat__value">{{ $countsByStatus['interview'] ?? 0 }}</p>
        </div>
        <div class="stat bg-mint">
            <p class="stat__label">Diterima</p>
            <p class="stat__value">{{ $countsByStatus['accepted'] ?? 0 }}</p>
        </div>
    </div>

    <div class="layout-aside">
        {{-- Kolom Kiri: Tab Filter Status & Daftar Lamaran --}}
        <div>
            <nav aria-label="Filter status lamaran">
                <ul class="tabs">
                    <li>
                        <a
                            class="tab"
                            href="{{ route('seeker.dashboard') }}"
                            @if ($activeStatus === '') aria-current="page" @endif
                        >
                            Semua · {{ $totalApplications }}
                        </a>
                    </li>
                    @foreach (\App\Models\Application::STATUSES as $statusKey => $statusLabel)
                        <li>
                            <a
                                class="tab"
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
                    <div class="empty stack stack--sm" role="status">
                        <h2>Belum ada lamaran{{ $activeStatus ? ' dengan status '.\App\Models\Application::STATUSES[$activeStatus] : '' }}</h2>
                        <p>Temukan lowongan dari perusahaan inklusif yang menyediakan akomodasi sesuai kebutuhanmu.</p>
                        <div>
                            @if ($activeStatus !== '')
                                <a class="btn btn--secondary" href="{{ route('seeker.dashboard') }}">Lihat semua lamaran</a>
                            @endif
                            <a class="btn" href="{{ route('jobs.index') }}">Jelajahi lowongan</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="stack">
                    @foreach ($applications as $application)
                        @php
                            $job = $application->jobListing;
                            $company = $job?->company;
                        @endphp
                        <article
                            class="card {{ $application->status === 'interview' ? 'card--strong' : '' }} stack stack--sm"
                            aria-labelledby="app-title-{{ $application->id }}"
                        >
                            <div class="row" style="align-items: flex-start;">
                                <span class="logo-tile bg-{{ $job?->pastel() ?? 'peach' }}" aria-hidden="true">
                                    {{ $company?->initials() ?? '?' }}
                                </span>

                                <div style="flex: 1 1 auto; min-width: 0;">
                                    <h2 id="app-title-{{ $application->id }}" style="font-size: 1.25rem; margin: 0;">
                                        @if ($job)
                                            <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                        @else
                                            Lowongan tidak tersedia
                                        @endif
                                    </h2>
                                    <p class="text-muted" style="margin: 0;">
                                        {{ $company?->name ?? '-' }}
                                        @if ($job?->location) · {{ $job->location }} @endif
                                        · Dilamar {{ $application->created_at->translatedFormat('d M Y') }}
                                    </p>
                                </div>

                                @include('partials.status-badge', ['status' => $application->status])
                            </div>

                            <div class="card__subtle row row--between">
                                <div class="stack stack--sm" style="gap: .25rem;">
                                    <div>
                                        <strong>Preferensi wawancara: {{ $application->interviewPreferenceLabel() }}</strong>
                                        @if (filled($application->accommodation_note))
                                            <p class="text-muted text-small" style="margin: 0;">
                                                Catatan akomodasi: "{{ $application->accommodation_note }}"
                                            </p>
                                        @endif
                                    </div>
                                    <p class="text-muted text-small" style="margin: 0;">
                                        CV: {{ $application->cv_original_name ?: 'Dokumen CV' }}
                                        · Info akomodasi profil: {{ $application->share_accommodation ? 'Dibagikan ke perekrut' : 'Tidak dibagikan' }}
                                    </p>
                                </div>

                                <div class="row">
                                    <a
                                        class="btn btn--secondary"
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
                                                class="btn btn--danger"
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
        <aside class="stack" aria-label="Ringkasan wawancara dan profil">
            @if ($upcomingInterview && $upcomingInterview->jobListing)
                <section class="card card--dark stack stack--sm" aria-labelledby="h-wawancara">
                    <h2 id="h-wawancara" style="font-size: 1.25rem; margin: 0;">Tahap wawancara aktif</h2>
                    <p style="margin: 0; font-weight: 700;">
                        {{ $upcomingInterview->jobListing->title }} · {{ $upcomingInterview->jobListing->company?->name }}
                    </p>
                    <p class="text-muted text-small" style="margin: 0;">
                        Format pilihan: {{ $upcomingInterview->interviewPreferenceLabel() }}
                    </p>
                    <div style="margin-top: .25rem;">
                        <a class="btn btn--sky" href="{{ route('jobs.show', $upcomingInterview->jobListing) }}">
                            Lihat detail lowongan
                        </a>
                    </div>
                </section>
            @endif

            <section class="card stack stack--sm" aria-labelledby="h-kelengkapan">
                <h2 id="h-kelengkapan" style="font-size: 1.25rem; margin: 0;">Kelengkapan profil</h2>
                <div
                    class="progress"
                    role="progressbar"
                    aria-valuenow="{{ $profileCompletion }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Kelengkapan profil {{ $profileCompletion }} persen"
                >
                    <div class="progress__bar" style="width: {{ $profileCompletion }}%;"></div>
                </div>
                <p class="text-muted text-small" style="margin: 0;">
                    <strong>{{ $profileCompletion }}%</strong> — lengkapi keahlian, pengalaman, dan kebutuhan akomodasimu agar perekrut lebih siap.
                </p>
                @if (Route::has('seeker.profile.edit'))
                    <div>
                        <a class="btn btn--secondary" href="{{ route('seeker.profile.edit') }}">Kelola profil</a>
                    </div>
                @endif
            </section>

            <section class="card stack stack--sm" aria-labelledby="h-akomodasi-saya">
                <h2 id="h-akomodasi-saya" style="font-size: 1.25rem; margin: 0;">Kebutuhan akomodasimu</h2>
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
                    <p class="text-muted text-small" style="margin: 0;">
                        Kamu belum memilih kebutuhan akomodasi di profil.
                    </p>
                @endif
            </section>
        </aside>
    </div>
@endsection
