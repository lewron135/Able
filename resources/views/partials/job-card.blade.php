<article class="job-card job-card--{{ $job->pastel() }} h-100" aria-labelledby="job-{{ $job->id }}">
    <div class="job-card__panel">
        <div class="job-card__top d-flex align-items-center justify-content-between gap-2">
            <span class="job-card__date">{{ $job->created_at->translatedFormat('d M Y') }}</span>
            <button type="button" class="icon-btn" aria-label="Simpan lowongan {{ $job->title }}" aria-pressed="false" data-bookmark>
                <img src="{{ asset('img/icons/bookmark.svg') }}" width="18" height="18" alt="">
            </button>
        </div>

        <div class="job-card__heading d-flex align-items-start gap-2">
            <div class="job-card__titles flex-grow-1">
                <p class="job-card__company mb-0">{{ $job->company->name }}</p>
                <h2 class="job-card__title mb-0" id="job-{{ $job->id }}">
                    <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                </h2>
            </div>
            <span class="job-card__logo" aria-hidden="true">{{ $job->company->initials() }}</span>
        </div>

        <ul class="chips d-flex flex-wrap gap-1 list-unstyled mb-0" aria-label="Jadwal kerja">
            <li class="chip">{{ $job->employmentTypeLabel() }}</li>
            <li class="chip">{{ $job->workTypeLabel() }}</li>
        </ul>

        @if ($job->accommodations->isNotEmpty())
            <ul class="chips d-flex flex-wrap gap-1 list-unstyled mb-0" aria-label="Akomodasi tersedia">
                @foreach ($job->accommodations as $acc)
                    <li class="chip chip--accommodation">
                        <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt="">
                        {{ $acc->name }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="job-card__footer d-flex align-items-center gap-2">
        <div class="job-card__meta flex-grow-1">
            <p class="job-card__salary mb-0 fw-bold">{{ $job->salaryLabel() }}</p>
            <p class="job-card__place mb-0 text-muted small">{{ $job->location }}</p>
        </div>
        <a class="btn btn-dark" href="{{ route('jobs.show', $job) }}" aria-label="Detail lowongan {{ $job->title }}">Detail</a>
    </div>
</article>
