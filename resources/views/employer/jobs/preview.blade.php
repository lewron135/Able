{{-- Pratinjau kartu lowongan. Isinya diperbarui public/js/job-preview.js saat form diisi. --}}
@php
    $preview = (new \App\Models\JobListing())->forceFill([
        'company_id' => $company->id,
        'title' => old('title', $job->title),
        'location' => old('location', $job->location),
        'work_type' => (string) old('work_type', $job->work_type),
        'employment_type' => (string) old('employment_type', $job->employment_type),
        'salary_min' => (int) old('salary_min', $job->salary_min),
        'salary_max' => (int) old('salary_max', $job->salary_max),
    ]);
@endphp
<h2 class="h4" id="h-pratinjau">Pratinjau kartu</h2>
<article class="job-card job-card--{{ $preview->pastel() }}" data-job-preview aria-labelledby="h-pratinjau">
    <div class="job-card__panel">
        <div class="job-card__top">
            <span class="job-card__date">{{ ($job->created_at ?? now())->translatedFormat('d M Y') }}</span>
        </div>
        <div class="job-card__heading">
            <div class="job-card__titles">
                <p class="job-card__company">{{ $company->name }}</p>
                <p class="job-card__title fw-bold" data-preview="title" data-empty="Judul lowongan">{{ $preview->title ?: 'Judul lowongan' }}</p>
            </div>
            <span class="job-card__logo" aria-hidden="true">{{ $company->initials() }}</span>
        </div>
        <ul class="chips" aria-label="Jadwal kerja">
            <li class="chip" data-preview="employment_type" @if (! $preview->employment_type) hidden @endif>{{ $preview->employmentTypeLabel() }}</li>
            <li class="chip" data-preview="work_type" @if (! $preview->work_type) hidden @endif>{{ $preview->workTypeLabel() }}</li>
        </ul>
        <ul class="chips" aria-label="Akomodasi tersedia">
            @foreach ($accommodations as $accommodation)
                <li class="chip chip--accommodation" data-preview-accommodation="{{ $accommodation->id }}"
                    @if (! in_array($accommodation->id, $selectedAccommodations, true)) hidden @endif>
                    <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt="">
                    {{ $accommodation->name }}
                </li>
            @endforeach
        </ul>
    </div>
    <div class="job-card__footer">
        <div class="job-card__meta">
            <p class="job-card__salary" data-preview="salary">{{ $preview->salaryLabel() }}</p>
            <p class="job-card__place" data-preview="location" data-empty="Lokasi">{{ $preview->location ?: 'Lokasi' }}</p>
        </div>
    </div>
</article>
