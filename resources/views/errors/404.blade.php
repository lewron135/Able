@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <div class="card">
        <div class="empty d-flex flex-column gap-2">
            <h1>Halaman tidak ditemukan</h1>
            <p>Alamatnya mungkin salah ketik, atau lowongannya sudah tidak tersedia.</p>
            <div><a class="btn btn-dark" href="{{ route('jobs.index') }}">Ke daftar lowongan</a></div>
        </div>
    </div>
@endsection
