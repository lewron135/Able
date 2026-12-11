@extends('layouts.app')

@section('title', 'Akses ditolak')

@section('content')
    <div class="card">
        <div class="empty d-flex flex-column gap-2">
            <h1>Akses ditolak</h1>
            <p>Akunmu tidak punya izin untuk membuka halaman ini.</p>
            <div><a class="btn btn-dark" href="{{ route('jobs.index') }}">Ke daftar lowongan</a></div>
        </div>
    </div>
@endsection
