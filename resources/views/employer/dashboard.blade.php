@extends('layouts.app')

@section('title', 'Dashboard perusahaan')

@php
    $badge = ['pending' => 'badge--unverified', 'verified' => 'badge--verified', 'rejected' => 'badge--danger'];
@endphp

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Dashboard {{ $company->name }}</h1>
            <p>Status: <span class="badge rounded-pill {{ $badge[$company->verification_status] ?? '' }}">{{ $company->statusLabel() }}</span></p>
        </div>
        <a class="btn btn-dark" href="{{ route('employer.jobs.create') }}">Buat lowongan baru</a>
    </div>

    @unless ($company->is_verified)
        <div class="alert alert--warning mb-4" role="status">
            <span class="alert__icon" aria-hidden="true">!</span>
            <div class="alert__body">
                Lowonganmu belum tampil untuk publik sampai perusahaan diverifikasi admin.
                @if ($company->verification_status === 'rejected' && $company->rejection_reason)
                    <br><strong>Alasan penolakan:</strong> {{ $company->rejection_reason }}
                @endif
                @if (Route::has('employer.profile.edit'))
                    <br><a class="link" href="{{ route('employer.profile.edit') }}">Lengkapi profil perusahaan</a>
                @endif
            </div>
        </div>
    @endunless

    <section aria-labelledby="h-ringkasan">
        <h2 id="h-ringkasan" class="visually-hidden">Ringkasan</h2>
        <div class="grid-stats">
            <div class="stat bg-mint"><p class="stat__label">Lowongan dibuka</p><p class="stat__value">{{ $openJobs }}</p></div>
            <div class="stat bg-gray"><p class="stat__label">Lowongan ditutup</p><p class="stat__value">{{ $closedJobs }}</p></div>
            <div class="stat bg-blue"><p class="stat__label">Total lamaran</p><p class="stat__value">{{ $totalApplications }}</p></div>
            @foreach (\App\Models\Application::STATUSES as $key => $label)
                <div class="stat bg-lavender"><p class="stat__label">{{ $label }}</p><p class="stat__value">{{ $countsByStatus[$key] ?? 0 }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="card mt-4" aria-labelledby="h-terbaru">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 id="h-terbaru" class="h4 mb-0">Lamaran terbaru</h2>
            <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.jobs.index') }}">Semua lowongan</a>
        </div>
        @forelse ($latestApplications as $application)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3 mt-3">
                <div>
                    <strong>{{ $application->user->name }}</strong><br>
                    <span class="text-muted">{{ $application->jobListing->title }} · {{ $application->created_at->translatedFormat('d M Y') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @include('partials.status-badge', ['status' => $application->status])
                    <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.applicants', $application->jobListing) }}">
                        Lihat<span class="visually-hidden"> pelamar {{ $application->jobListing->title }}</span>
                    </a>
                </div>
            </div>
        @empty
            <p class="mb-0">Belum ada lamaran masuk.</p>
        @endforelse
    </section>
@endsection
