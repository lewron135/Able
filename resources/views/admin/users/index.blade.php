@extends('layouts.app')

@section('title', 'Manajemen pengguna')

@section('content')
    <div class="page-head">
        <h1>Manajemen pengguna</h1>
        <p>Pelamar dan perusahaan terdaftar.</p>
    </div>

    <form class="card form mb-4" method="GET" action="{{ route('admin.users.index') }}" role="search" aria-label="Cari dan filter pengguna">
        <div class="form-grid">
            <div class="field field--full">
                <label class="label form-label" for="q">Cari nama atau email</label>
                <input class="input form-control" type="search" id="q" name="q" value="{{ $q }}">
            </div>
            <div class="field">
                <label class="label form-label" for="role">Peran</label>
                <select class="select form-select" id="role" name="role">
                    <option value="">Semua peran</option>
                    <option value="seeker" @selected($role === 'seeker')>Pelamar</option>
                    <option value="employer" @selected($role === 'employer')>Perusahaan</option>
                </select>
            </div>
            <div class="field">
                <label class="label form-label" for="status">Status akun</label>
                <select class="select form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="suspended" @selected($status === 'suspended')>Dinonaktifkan</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary btn-dark" type="submit">Terapkan</button>
            <a class="btn btn--ghost btn-link" href="{{ route('admin.users.index') }}">Atur ulang</a>
        </div>
    </form>

    <div class="table-wrap table-responsive">
        <table class="table">
            <caption>{{ $users->total() }} pengguna ditemukan</caption>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Peran</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <th scope="row">{{ $user->name }}</th>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roleLabel() }}</td>
                        <td>
                            @if ($user->isSuspended())
                                <span class="badge badge--danger">Dinonaktifkan</span>
                            @else
                                <span class="badge badge--verified">Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.users.show', $user) }}">
                                Detail<span class="visually-hidden"> {{ $user->name }}</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection
