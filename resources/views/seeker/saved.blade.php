@extends('layouts.app')

@section('title', 'Lowongan tersimpan')

@section('content')
    <div class="page-head">
        <h1>Lowongan tersimpan</h1>
        <p>Lowongan yang kamu tandai untuk dilihat lagi.</p>
    </div>

    @if ($jobs->isEmpty())
        <div class="card">
            <div class="empty d-flex flex-column gap-2" role="status">
                <h2>Belum ada lowongan tersimpan</h2>
                <p>Tekan ikon bookmark pada kartu lowongan untuk menyimpannya.</p>
                <div><a class="btn btn-dark" href="{{ route('jobs.index') }}">Cari lowongan</a></div>
            </div>
        </div>
    @else
        <div class="grid-cards">
            @foreach ($jobs as $job)
                @include('partials.job-card', ['job' => $job])
            @endforeach
        </div>

        {{ $jobs->links() }}
    @endif
@endsection
