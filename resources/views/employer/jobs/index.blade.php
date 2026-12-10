@extends('layouts.app')

@section('title', 'Lowongan saya')

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Lowongan saya</h1>
            <p>Kelola lowongan {{ $company->name }} dan lihat pelamar yang masuk.</p>
        </div>
        <a class="btn btn-dark" href="{{ route('employer.jobs.create') }}">Buat lowongan baru</a>
    </div>

    @if ($jobs->isEmpty())
        <div class="card">
            <div class="empty d-flex flex-column gap-2" role="status">
                <h2>Belum ada lowongan</h2>
                <p>Buat lowongan pertamamu dan cantumkan akomodasi yang tersedia di kantor.</p>
                <div><a class="btn btn-dark" href="{{ route('employer.jobs.create') }}">Buat lowongan</a></div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="table">
                    <caption class="sr-only">Daftar lowongan perusahaan</caption>
                    <thead>
                        <tr>
                            <th scope="col">Lowongan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Pelamar</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jobs as $job)
                            <tr>
                                <td>
                                    <strong>{{ $job->title }}</strong>
                                    <span class="cell-sub">
                                        {{ $job->location }} · {{ $job->workTypeLabel() }} · {{ $job->employmentTypeLabel() }}
                                        · Dibuat {{ $job->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td>@include('partials.status-badge', ['status' => $job->status])</td>
                                <td>{{ $job->applications_count }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.applicants', $job) }}" aria-label="Lihat pelamar {{ $job->title }}">Pelamar</a>
                                        <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.jobs.edit', $job) }}" aria-label="Ubah lowongan {{ $job->title }}">Ubah</a>
                                        <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}"
                                              data-confirm="Hapus lowongan {{ $job->title }}? Semua lamaran dan CV di dalamnya ikut terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn--danger btn-outline-danger" aria-label="Hapus lowongan {{ $job->title }}">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $jobs->links() }}
    @endif
@endsection
