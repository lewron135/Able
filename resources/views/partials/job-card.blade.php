<article class="job-card job-card--{{ $job->pastel() }}" aria-labelledby="job-{{ $job->id }}">
    <div class="job-card__panel">
        <div class="job-card__top">
            <span class="job-card__date">{{ $job->created_at->translatedFormat('d M Y') }}</span>
            <button type="button" class="icon-btn" aria-label="Simpan lowongan {{ $job->title }}" aria-pressed="false" data-bookmark>
                <img src="{{ asset('img/icons/bookmark.svg') }}" width="18" height="18" alt="">
            </button>
        </div>

        <div class="job-card__heading">
            <div class="job-card__titles">
                <p class="job-card__company">{{ $job->company->name }}</p>
                <h2 class="job-card__title" id="job-{{ $job->id }}">
                    <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                </h2>
            </div>
            <span class="job-card__logo" aria-hidden="true">{{ $job->company->initials() }}</span>
        </div>

        <ul class="chips" aria-label="Jadwal kerja">
            <li class="chip">{{ $job->employmentTypeLabel() }}</li>
            <li class="chip">{{ $job->workTypeLabel() }}</li>
        </ul>

        @if ($job->accommodations->isNotEmpty())
            <ul class="chips" aria-label="Akomodasi tersedia">
                @foreach ($job->accommodations as $acc)
                    <li class="chip chip--accommodation">
                        <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt="">
                        {{ $acc->name }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="job-card__footer">
        <div class="job-card__meta">
            <p class="job-card__salary">{{ $job->salaryLabel() }}</p>
            <p class="job-card__place">{{ $job->location }}</p>
        </div>
        <a class="btn" href="{{ route('jobs.show', $job) }}" aria-label="Detail lowongan {{ $job->title }}">Detail</a>
    </div>
</article>
