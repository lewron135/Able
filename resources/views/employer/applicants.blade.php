@extends('layouts.app')

@section('title', 'Pelamar '.$job->title)

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Pelamar: {{ $job->title }}</h1>
            <p>{{ $totalApplications }} lamaran masuk · @include('partials.status-badge', ['status' => $job->status])</p>
        </div>
        <a class="btn btn--secondary btn-outline-dark" href="{{ route('employer.jobs.index') }}">Kembali ke lowongan</a>
    </div>

    <nav aria-label="Filter status lamaran">
        <ul class="tabs">
            <li>
                <a class="tab @if ($activeStatus === '') active @endif" href="{{ route('employer.applicants', $job) }}"
                   @if ($activeStatus === '') aria-current="page" @endif>Semua · {{ $totalApplications }}</a>
            </li>
            @foreach (\App\Models\Application::STATUSES as $key => $label)
                <li>
                    <a class="tab @if ($activeStatus === $key) active @endif" href="{{ route('employer.applicants', [$job, 'status' => $key]) }}"
                       @if ($activeStatus === $key) aria-current="page" @endif>{{ $label }} · {{ $countsByStatus[$key] ?? 0 }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($applications->isEmpty())
        <div class="card">
            <div class="empty d-flex flex-column gap-2" role="status">
                <h2>Belum ada pelamar{{ $activeStatus ? ' dengan status '.\App\Models\Application::STATUSES[$activeStatus] : '' }}</h2>
                <p>Lamaran yang masuk akan muncul di sini.</p>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="table">
                    <caption class="sr-only">Daftar pelamar untuk {{ $job->title }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">Pelamar</th>
                            <th scope="col">Dilamar</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            @php($applicant = $application->user)
                            <tr>
                                <td>
                                    <strong>{{ $applicant->name }}</strong>
                                    <span class="cell-sub">{{ $applicant->email }}@if ($applicant->phone) · {{ $applicant->phone }}@endif</span>
                                    @if ($applicant->seekerProfile?->headline)
                                        <span class="cell-sub">{{ $applicant->seekerProfile->headline }}</span>
                                    @endif
                                    <span class="cell-sub">Wawancara: {{ $application->interviewPreferenceLabel() }}</span>

                                    {{-- Info disabilitas/akomodasi hanya tampil jika pelamar mengizinkan --}}
                                    @if ($application->canShowAccommodationToEmployer())
                                        @if ($applicant->seekerProfile->disability_type)
                                            <span class="cell-sub">Disabilitas: {{ $applicant->seekerProfile->disability_type }}</span>
                                        @endif
                                        @if ($applicant->accommodations->isNotEmpty())
                                            <span class="cell-sub">Kebutuhan akomodasi: {{ $applicant->accommodations->pluck('name')->join(', ') }}</span>
                                        @endif
                                    @endif
                                    @if (filled($application->accommodation_note))
                                        <span class="cell-sub">Catatan akomodasi: "{{ $application->accommodation_note }}"</span>
                                    @endif
                                    @if (filled($application->cover_letter))
                                        <details class="cell-sub">
                                            <summary>Surat pengantar</summary>
                                            {{ $application->cover_letter }}
                                        </details>
                                    @endif
                                </td>
                                <td>{{ $application->created_at->translatedFormat('d M Y') }}</td>
                                <td>@include('partials.status-badge', ['status' => $application->status])</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn--secondary btn-outline-dark" href="{{ route('applications.cv', $application) }}"
                                           aria-label="Unduh CV {{ $applicant->name }}">Unduh CV</a>
                                        <form method="POST" action="{{ route('employer.applications.status', $application) }}" class="row">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only visually-hidden" for="status-{{ $application->id }}">Ubah status lamaran {{ $applicant->name }}</label>
                                            <select class="form-select select" id="status-{{ $application->id }}" name="status" style="width: auto;">
                                                @foreach (\App\Models\Application::STATUSES as $value => $label)
                                                    <option value="{{ $value }}" @selected($value === $application->status)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-dark">Simpan</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $applications->links() }}
    @endif
@endsection
