@extends('layouts.app')

@section('title', 'Verifikasi perusahaan')

@php
    $badge = ['pending' => 'badge--unverified', 'verified' => 'badge--verified', 'rejected' => 'badge--danger'];
@endphp

@section('content')
    <div class="page-head">
        <h1>Verifikasi perusahaan</h1>
        <p>Hanya perusahaan terverifikasi yang lowongannya tampil di portal.</p>
    </div>

    <form class="card form mb-4" method="GET" action="{{ route('admin.companies.index') }}" role="search" aria-label="Cari dan filter perusahaan">
        <div class="form-grid">
            <div class="field">
                <label class="label form-label" for="q">Cari nama perusahaan atau email</label>
                <input class="input form-control" type="search" id="q" name="q" value="{{ $q }}">
            </div>
            <div class="field">
                <label class="label form-label" for="status">Status verifikasi</label>
                <select class="select form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Company::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }} ({{ $counts[$value] ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary btn-dark" type="submit">Terapkan</button>
            <a class="btn btn--ghost btn-link" href="{{ route('admin.companies.index') }}">Atur ulang</a>
        </div>
    </form>

    <div class="table-wrap table-responsive">
        <table class="table">
            <caption>{{ $companies->total() }} perusahaan ditemukan</caption>
            <thead>
                <tr>
                    <th scope="col">Perusahaan</th>
                    <th scope="col">Email akun</th>
                    <th scope="col">Mendaftar</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                    <tr>
                        <th scope="row">{{ $company->name }}</th>
                        <td>{{ $company->user?->email }}</td>
                        <td>{{ $company->created_at->translatedFormat('d M Y') }}</td>
                        <td><span class="badge {{ $badge[$company->verification_status] ?? '' }}">{{ $company->statusLabel() }}</span></td>
                        <td>
                            <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.companies.show', $company) }}">
                                Detail<span class="visually-hidden"> {{ $company->name }}</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Tidak ada perusahaan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $companies->links() }}
@endsection
