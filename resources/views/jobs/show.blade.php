@extends('layouts.app')

@section('title', $job->title.' — '.$job->company->name)

@php
    $interviewDetails = [
        'video_jbi' => [
            'title' => 'Video call + JBI',
            'sub' => 'Juru bahasa isyarat ikut di panggilan',
        ],
        'text_chat' => [
            'title' => 'Chat teks',
            'sub' => 'Tanya-jawab tertulis secara langsung',
        ],
        'in_person' => [
            'title' => 'Tatap muka',
            'sub' => 'Di kantor yang ramah kursi roda',
        ],
    ];
@endphp

@section('content')
    <div class="mb-3">
        <a class="link" href="{{ route('jobs.index') }}">‹ Kembali ke daftar lowongan</a>
    </div>

    @unless ($job->company->is_verified)
        <div class="alert alert--warning" role="status">
            <span class="alert__icon" aria-hidden="true">!</span>
            <div class="alert__body">Perusahaan ini belum terverifikasi, jadi lowongan belum tampil untuk publik dan belum bisa dilamar.</div>
        </div>
    @endunless

    {{-- Kartu Header Lowongan --}}
    <section class="card mb-4" aria-labelledby="job-title">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div class="d-flex align-items-start gap-3 flex-grow-1">
                <span class="logo-tile bg-{{ $job->pastel() }}" style="width: 64px; height: 64px; border-radius: var(--radius-pill); font-size: 1.125rem;" aria-hidden="true">
                    {{ $job->company->initials() }}
                </span>

                <div class="d-flex flex-column gap-2 flex-grow-1">
                    <div>
                        <h1 id="job-title" class="mb-1">{{ $job->title }}</h1>
                        <p class="text-muted mb-0" style="font-size: 1.0625rem;">
                            {{ $job->company->name }} · {{ $job->location }} · {{ $job->workTypeLabel() }}
                        </p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                        @if ($job->company->is_verified)
                            <span class="badge rounded-pill badge--verified">
                                <span aria-hidden="true">✓</span> Perusahaan inklusif terverifikasi
                            </span>
                        @else
                            @include('partials.status-badge', ['status' => 'unverified'])
                        @endif

                        <span class="badge rounded-pill">{{ $job->employmentTypeLabel() }}</span>
                        <span class="badge rounded-pill">{{ $job->salaryLabel() }}</span>

                        @if ($job->category)
                            <span class="badge rounded-pill">{{ $job->category->name }}</span>
                        @endif

                        @if (! $job->isOpen())
                            @include('partials.status-badge', ['status' => 'closed'])
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn--secondary btn-outline-dark" aria-pressed="false" id="btn-save-job">
                    Simpan
                </button>
                @if ($job->isOpen() && $job->company->is_verified)
                    <a class="btn btn-dark" href="#form-lamar">Lamar sekarang</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Layout 2 Kolom (Bootstrap Grid): Kiri Detail & Akomodasi, Kanan Form Lamar Mudah --}}
    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            {{-- 1. Akomodasi yang disediakan --}}
            <section class="card d-flex flex-column gap-3" aria-labelledby="h-akomodasi">
                <div>
                    <h2 id="h-akomodasi" class="mb-1">Akomodasi yang disediakan</h2>
                    <p class="text-muted mb-0">
                        Dikonfirmasi perusahaan dan dicek tim {{ config('app.name') }}.
                    </p>
                </div>

                @if ($job->accommodations->isNotEmpty())
                    <ul class="row row-cols-1 row-cols-md-2 g-3 list-unstyled mb-0">
                        @foreach ($job->accommodations as $acc)
                            <li class="col">
                                <div class="acc-item h-100">
                                    <span class="acc-item__icon" aria-hidden="true">
                                        <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="16" height="16" alt="">
                                    </span>
                                    <div>
                                        <h3 class="acc-item__title">{{ $acc->name }}</h3>
                                        <p class="acc-item__desc">{{ $acc->description }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">Belum ada rincian akomodasi untuk lowongan ini.</p>
                @endif
            </section>

            {{-- 2. Tentang peran ini & Kualifikasi --}}
            <section class="card d-flex flex-column gap-3" aria-labelledby="h-tentang">
                <div class="d-flex flex-column gap-2">
                    <h2 id="h-tentang">Tentang peran ini</h2>
                    <div style="white-space: pre-line;">{{ $job->description }}</div>
                </div>

                @if (filled($job->requirements))
                    <div class="d-flex flex-column gap-2">
                        <h3>Kualifikasi</h3>
                        <div style="white-space: pre-line;">{{ $job->requirements }}</div>
                    </div>
                @endif

                @if (filled($job->company->description))
                    <div class="card__subtle d-flex flex-column gap-1">
                        <h3 class="h6 mb-0">Tentang {{ $job->company->name }}</h3>
                        <p class="text-muted text-small mb-0">
                            {{ $job->company->description }}
                        </p>
                    </div>
                @endif
            </section>

            {{-- 3. Proses rekrutmen --}}
            <section class="card d-flex flex-column gap-3" aria-labelledby="h-proses">
                <h2 id="h-proses">Proses rekrutmen</h2>
                <ol class="row row-cols-2 row-cols-md-4 g-3 list-unstyled mb-0">
                    <li class="col">
                        <span class="step-item__num" aria-hidden="true">1</span>
                        <p class="step-item__title">Kirim lamaran</p>
                        <p class="step-item__desc">± 5 menit</p>
                    </li>
                    <li class="col">
                        <span class="step-item__num" aria-hidden="true">2</span>
                        <p class="step-item__title">Review portofolio</p>
                        <p class="step-item__desc">Kabar dalam 7 hari</p>
                    </li>
                    <li class="col">
                        <span class="step-item__num" aria-hidden="true">3</span>
                        <p class="step-item__title">Wawancara</p>
                        <p class="step-item__desc">Format pilihanmu</p>
                    </li>
                    <li class="col">
                        <span class="step-item__num" aria-hidden="true">4</span>
                        <p class="step-item__title">Penawaran</p>
                        <p class="step-item__desc">Termasuk rencana akomodasi</p>
                    </li>
                </ol>
            </section>
        </div>

        {{-- Kolom Kanan: Kartu Lamar Mudah --}}
        <aside class="col-12 col-lg-4" id="form-lamar" aria-labelledby="h-lamar">
            <div class="card card--strong d-flex flex-column gap-3">
                <h2 id="h-lamar" class="mb-0">Lamar mudah</h2>

                @if (! $job->isOpen())
                    <div class="alert alert--warning alert-warning" role="status">
                        <span class="alert__icon" aria-hidden="true">!</span>
                        <div class="alert__body">Lowongan ini sudah ditutup dan tidak lagi menerima lamaran baru.</div>
                    </div>
                @elseif ($existingApplication)
                    <div class="alert alert--success alert-success" role="status">
                        <span class="alert__icon" aria-hidden="true">✓</span>
                        <div class="alert__body">
                            <strong>Kamu sudah melamar posisi ini.</strong><br>
                            Status saat ini: {{ $existingApplication->statusLabel() }}.
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        @if (Route::has('seeker.dashboard'))
                            <a class="btn btn-dark w-100 btn--block" href="{{ route('seeker.dashboard') }}">Pantau di Lamaran Saya</a>
                        @endif
                        @if (Route::has('applications.cv'))
                            <a class="btn btn--secondary btn-outline-dark w-100 btn--block" href="{{ route('applications.cv', $existingApplication) }}">
                                Unduh CV yang dikirim ({{ $existingApplication->cv_original_name }})
                            </a>
                        @endif
                    </div>
                @elseif (! $job->company->is_verified)
                    <p class="text-muted mb-0">Lamaran dibuka setelah perusahaan diverifikasi.</p>
                @elseif (auth()->check() && ! auth()->user()->isSeeker())
                    <div class="alert alert--info alert-info" role="note">
                        <span class="alert__icon" aria-hidden="true">i</span>
                        <div class="alert__body">
                            Kamu masuk sebagai <strong>{{ auth()->user()->roleLabel() }}</strong>. Hanya akun Pelamar yang dapat mengirim lamaran kerja.
                        </div>
                    </div>
                @elseif (! auth()->check())
                    <p class="text-muted mb-0">
                        Masuk sebagai pelamar untuk mengunggah CV, memilih format wawancara, dan menyertakan kebutuhan akomodasimu.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        @if (Route::has('login'))
                            <a class="btn btn-dark btn-lg w-100 btn--block btn--lg" href="{{ route('login') }}">Masuk untuk melamar</a>
                        @else
                            <p class="text-small text-muted">Route login sedang disiapkan tim Auth.</p>
                        @endif
                        @if (Route::has('register'))
                            <a class="btn btn--secondary btn-outline-dark w-100 btn--block" href="{{ route('register') }}">Daftar akun pelamar</a>
                        @endif
                    </div>
                @else
                    @include('partials.form-errors')

                    <form class="form d-flex flex-column gap-3" method="POST" action="{{ route('applications.store', $job) }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="field">
                            <label class="form-label label" for="applicant_name">Nama lengkap</label>
                            <input
                                class="form-control input"
                                type="text"
                                id="applicant_name"
                                value="{{ auth()->user()->name }}"
                                readonly
                                aria-describedby="applicant_name-hint"
                            >
                            <p class="form-text hint text-small" id="applicant_name-hint">Diambil dari profil akunmu.</p>
                        </div>

                        <div class="field">
                            <label class="form-label label" for="cv">
                                CV atau portofolio <span class="required" aria-hidden="true">*</span>
                            </label>
                            <p class="form-text hint text-small" id="cv-hint">PDF, DOC, atau DOCX, maks. 5 MB.</p>
                            <input
                                class="form-control input @error('cv') is-invalid @enderror"
                                type="file"
                                id="cv"
                                name="cv"
                                accept=".pdf,.doc,.docx"
                                required
                                @error('cv') aria-invalid="true" aria-describedby="cv-hint cv-error" @else aria-describedby="cv-hint" @enderror
                            >
                            @error('cv')
                                <p class="invalid-feedback field-error" id="cv-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset class="fieldset">
                            <legend>Format wawancara yang kamu inginkan</legend>
                            <div class="d-flex flex-column gap-2">
                                @foreach (\App\Models\Application::INTERVIEW_PREFERENCES as $value => $label)
                                    @php
                                        $info = $interviewDetails[$value] ?? ['title' => $label, 'sub' => ''];
                                        $checked = old('interview_preference', 'video_jbi') === $value;
                                    @endphp
                                    <label class="radio-card">
                                        <input
                                            type="radio"
                                            name="interview_preference"
                                            value="{{ $value }}"
                                            @checked($checked)
                                        >
                                        <span>
                                            <span class="radio-card__title">{{ $info['title'] }}</span>
                                            @if ($info['sub'])
                                                <span class="radio-card__sub">{{ $info['sub'] }}</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('interview_preference')
                                <p class="invalid-feedback field-error" id="interview_preference-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="field">
                            <label class="form-label label" for="accommodation_note">
                                Akomodasi lain yang kamu butuhkan <span class="optional">(opsional)</span>
                            </label>
                            <textarea
                                class="form-control textarea @error('accommodation_note') is-invalid @enderror"
                                id="accommodation_note"
                                name="accommodation_note"
                                rows="3"
                                style="min-height: 5.5rem;"
                                placeholder="Contoh: waktu tambahan untuk tes, materi dikirim lebih dulu"
                                @error('accommodation_note') aria-invalid="true" aria-describedby="accommodation_note-error" @enderror
                            >{{ old('accommodation_note') }}</textarea>
                            @error('accommodation_note')
                                <p class="invalid-feedback field-error" id="accommodation_note-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="form-label label" for="cover_letter">
                                Surat pengantar singkat <span class="optional">(opsional)</span>
                            </label>
                            <textarea
                                class="form-control textarea @error('cover_letter') is-invalid @enderror"
                                id="cover_letter"
                                name="cover_letter"
                                rows="3"
                                style="min-height: 5.5rem;"
                                placeholder="Ceritakan singkat pengalaman atau portofoliomu yang relevan"
                                @error('cover_letter') aria-invalid="true" aria-describedby="cover_letter-error" @enderror
                            >{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <p class="invalid-feedback field-error" id="cover_letter-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="form-check check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="share_accommodation"
                                value="1"
                                @checked(old('share_accommodation', true))
                            >
                            <span class="form-check-label">Bagikan kebutuhan akomodasi di profil saya ke perekrut ini</span>
                        </label>

                        <button type="submit" class="btn btn-dark btn-lg w-100 btn--block btn--lg">Kirim lamaran</button>
                    </form>
                @endif
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var saveBtn = document.getElementById('btn-save-job');
        if (saveBtn) {
            saveBtn.addEventListener('click', function () {
                var saved = saveBtn.getAttribute('aria-pressed') === 'true';
                saveBtn.setAttribute('aria-pressed', saved ? 'false' : 'true');
                saveBtn.textContent = saved ? 'Simpan' : 'Tersimpan ✓';
            });
        }
    })();
</script>
@endpush
