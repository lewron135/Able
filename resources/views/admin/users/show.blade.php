@extends('layouts.app')

@section('title', 'Detail pengguna')

@section('content')
    <p><a href="{{ route('admin.users.index') }}">← Kembali ke daftar pengguna</a></p>

    <div class="page-head">
        <h1>{{ $user->name }}</h1>
        <p>{{ $user->roleLabel() }} ·
            @if ($user->isSuspended())
                <span class="badge badge--danger">Dinonaktifkan</span>
            @else
                <span class="badge badge--verified">Aktif</span>
            @endif
        </p>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7 d-flex flex-column gap-4">
            <section class="card" aria-labelledby="h-akun">
                <h2 id="h-akun" class="h4">Data akun</h2>
                <dl class="mb-0">
                    <dt>Email</dt><dd>{{ $user->email }}</dd>
                    <dt>Telepon</dt><dd>{{ $user->phone ?: '-' }}</dd>
                    <dt>Terdaftar</dt><dd>{{ $user->created_at->translatedFormat('d F Y') }}</dd>
                    @if ($user->isSuspended())
                        <dt>Dinonaktifkan sejak</dt><dd>{{ $user->suspended_at->translatedFormat('d F Y H:i') }}</dd>
                    @endif
                </dl>
            </section>

            @if ($user->isSeeker())
                <section class="card" aria-labelledby="h-pelamar">
                    <h2 id="h-pelamar" class="h4">Aktivitas pelamar</h2>
                    <dl class="mb-0">
                        <dt>Headline</dt><dd>{{ $user->seekerProfile?->headline ?: '-' }}</dd>
                        <dt>Lokasi</dt><dd>{{ $user->seekerProfile?->location ?: '-' }}</dd>
                        <dt>Jumlah lamaran</dt><dd>{{ $user->applications_count }}</dd>
                        <dt>Pengalaman kerja</dt><dd>{{ $user->experiences_count }}</dd>
                        <dt>Riwayat pendidikan</dt><dd class="mb-0">{{ $user->educations_count }}</dd>
                    </dl>
                    <p class="hint form-text mt-2 mb-0">Info disabilitas dan akomodasi pelamar sengaja tidak ditampilkan demi privasi.</p>
                </section>
            @elseif ($user->company)
                <section class="card" aria-labelledby="h-perusahaan">
                    <h2 id="h-perusahaan" class="h4">Perusahaan</h2>
                    <p>{{ $user->company->name }} · <span class="badge">{{ $user->company->statusLabel() }}</span></p>
                    <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.companies.show', $user->company) }}">Lihat detail verifikasi</a>
                </section>
            @endif
        </div>

        <div class="col-12 col-lg-5">
            <section class="card" aria-labelledby="h-status-akun">
                <h2 id="h-status-akun" class="h4">Status akun</h2>
                @if ($user->isAdmin() || $user->is(auth()->user()))
                    <p class="mb-0">Akun admin tidak bisa dinonaktifkan.</p>
                @else
                    <p>{{ $user->isSuspended()
                        ? 'Akun ini tidak bisa masuk. Aktifkan kembali untuk memulihkan akses.'
                        : 'Menonaktifkan akun akan langsung mengeluarkan pengguna dan mencegahnya masuk.' }}</p>
                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}"
                          onsubmit="return confirm('{{ $user->isSuspended() ? 'Aktifkan kembali akun ini?' : 'Nonaktifkan akun ini?' }}')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn {{ $user->isSuspended() ? 'btn--primary btn-dark' : 'btn--danger btn-outline-danger' }}">
                            {{ $user->isSuspended() ? 'Aktifkan kembali akun' : 'Nonaktifkan akun' }}
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </div>
@endsection
