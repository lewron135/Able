@extends('layouts.app')

@section('title', 'Sesi sudah berakhir')

@section('content')
    <div class="card">
        <div class="empty d-flex flex-column gap-2">
            <h1>Sesi sudah berakhir</h1>
            <p>Halaman ini terlalu lama dibiarkan terbuka. Muat ulang halaman sebelumnya, lalu coba lagi.</p>
            <div><a class="btn btn-dark" href="{{ route('jobs.index') }}">Ke daftar lowongan</a></div>
        </div>
    </div>
@endsection
