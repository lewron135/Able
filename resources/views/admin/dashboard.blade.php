@extends('layouts.app')

@section('title', 'Dashboard admin')

@section('content')
    <div class="page-head">
        <h1>Dashboard admin</h1>
        <p>Ringkasan platform Able.</p>
    </div>

    <section aria-labelledby="h-statistik">
        <h2 id="h-statistik" class="visually-hidden">Statistik platform</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
            <div class="col"><div class="stat bg-blue h-100">
                <p class="stat__label">Total pelamar</p>
                <p class="stat__value">{{ number_format($stats['seekers'], 0, ',', '.') }}</p>
            </div></div>
            <div class="col"><div class="stat bg-mint h-100">
                <p class="stat__label">Perusahaan terverifikasi</p>
                <p class="stat__value">{{ number_format($stats['verified_companies'], 0, ',', '.') }}</p>
            </div></div>
            <div class="col"><div class="stat bg-peach h-100">
                <p class="stat__label">Menunggu verifikasi</p>
                <p class="stat__value">{{ number_format($stats['pending_companies'], 0, ',', '.') }}</p>
            </div></div>
            <div class="col"><div class="stat bg-lavender h-100">
                <p class="stat__label">Lowongan aktif</p>
                <p class="stat__value">{{ number_format($stats['active_jobs'], 0, ',', '.') }}</p>
            </div></div>
        </div>
    </section>

    <section class="card mt-4" aria-labelledby="h-pending">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 id="h-pending" class="h4 mb-0">Perusahaan menunggu verifikasi</h2>
            <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.companies.index', ['status' => 'pending']) }}">Lihat semua</a>
        </div>
        @forelse ($pendingCompanies as $company)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3 mt-3">
                <div>
                    <strong>{{ $company->name }}</strong><br>
                    <span class="text-muted">{{ $company->user?->email }} · Mendaftar {{ $company->created_at->translatedFormat('d M Y') }}</span>
                </div>
                <a class="btn btn--primary btn-dark" href="{{ route('admin.companies.show', $company) }}">
                    Tinjau<span class="visually-hidden"> {{ $company->name }}</span>
                </a>
            </div>
        @empty
            <p class="mb-0">Tidak ada perusahaan yang menunggu verifikasi. 🎉</p>
        @endforelse
    </section>
@endsection
