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
    <div style="margin-bottom: 1.25rem;">
        <a class="link" href="{{ route('jobs.index') }}">‹ Kembali ke daftar lowongan</a>
    </div>

    {{-- Kartu Header Lowongan --}}
    <section class="card" style="margin-bottom: 1.5rem;" aria-labelledby="job-title">
        <div class="row row--between" style="align-items: flex-start; gap: 1.25rem;">
            <div class="row" style="align-items: flex-start; gap: 1.125rem; flex: 1 1 auto;">
                <span class="logo-tile bg-{{ $job->pastel() }}" style="width: 64px; height: 64px; border-radius: var(--radius-pill); font-size: 1.125rem;" aria-hidden="true">
                    {{ $job->company->initials() }}
                </span>

                <div class="stack stack--sm" style="flex: 1 1 auto;">
                    <div>
                        <h1 id="job-title" style="margin-bottom: .25rem;">{{ $job->title }}</h1>
                        <p class="text-muted" style="margin: 0; font-size: 1.0625rem;">
                            {{ $job->company->name }} · {{ $job->location }} · {{ $job->workTypeLabel() }}
                        </p>
                    </div>

                    <div class="row" style="gap: .5rem; margin-top: .25rem;">
                        @if ($job->company->is_verified)
                            <span class="badge badge--verified">
                                <span aria-hidden="true">✓</span> Perusahaan inklusif terverifikasi
                            </span>
                        @else
                            @include('partials.status-badge', ['status' => 'unverified'])
                        @endif

                        <span class="badge">{{ $job->employmentTypeLabel() }}</span>
                        <span class="badge">{{ $job->salaryLabel() }}</span>

                        @if ($job->category)
                            <span class="badge">{{ $job->category->name }}</span>
                        @endif

                        @if (! $job->isOpen())
                            @include('partials.status-badge', ['status' => 'closed'])
                        @endif
                    </div>
                </div>
            </div>

            <div class="row" style="gap: .625rem;">
                <button type="button" class="btn btn--secondary" aria-pressed="false" id="btn-save-job">
                    Simpan
                </button>
                @if ($job->isOpen())
                    <a class="btn" href="#form-lamar">Lamar sekarang</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Layout 2 Kolom: Kiri Detail & Akomodasi, Kanan Form Lamar Mudah --}}
    <div class="layout-aside">
        <div class="stack stack--lg">
            {{-- 1. Akomodasi yang disediakan --}}
            <section class="card stack" aria-labelledby="h-akomodasi">
                <div>
                    <h2 id="h-akomodasi" style="margin-bottom: .25rem;">Akomodasi yang disediakan</h2>
                    <p class="text-muted" style="margin: 0;">
                        Dikonfirmasi perusahaan dan dicek tim {{ config('app.name') }}.
                    </p>
                </div>

                @if ($job->accommodations->isNotEmpty())
                    <ul class="acc-grid">
                        @foreach ($job->accommodations as $acc)
                            <li class="acc-item">
                                <span class="acc-item__icon" aria-hidden="true">
                                    <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="16" height="16" alt="">
                                </span>
                                <div>
                                    <h3 class="acc-item__title">{{ $acc->name }}</h3>
                                    <p class="acc-item__desc">{{ $acc->description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted" style="margin: 0;">Belum ada rincian akomodasi untuk lowongan ini.</p>
                @endif
            </section>

            {{-- 2. Tentang peran ini & Kualifikasi --}}
            <section class="card stack" aria-labelledby="h-tentang">
                <div class="stack stack--sm">
                    <h2 id="h-tentang">Tentang peran ini</h2>
                    <div style="white-space: pre-line;">{{ $job->description }}</div>
                </div>

                @if (filled($job->requirements))
                    <div class="stack stack--sm">
                        <h3>Kualifikasi</h3>
                        <div style="white-space: pre-line;">{{ $job->requirements }}</div>
                    </div>
                @endif

                @if (filled($job->company->description))
                    <div class="card__subtle stack stack--sm">
                        <h3 style="font-size: 1.0625rem; margin: 0;">Tentang {{ $job->company->name }}</h3>
                        <p class="text-muted text-small" style="margin: 0;">
                            {{ $job->company->description }}
                        </p>
                    </div>
                @endif
            </section>

            {{-- 3. Proses rekrutmen --}}
            <section class="card stack" aria-labelledby="h-proses">
                <h2 id="h-proses">Proses rekrutmen</h2>
                <ol class="steps-grid">
                    <li>
                        <span class="step-item__num" aria-hidden="true">1</span>
                        <p class="step-item__title">Kirim lamaran</p>
                        <p class="step-item__desc">± 5 menit</p>
                    </li>
                    <li>
                        <span class="step-item__num" aria-hidden="true">2</span>
                        <p class="step-item__title">Review portofolio</p>
                        <p class="step-item__desc">Kabar dalam 7 hari</p>
                    </li>
                    <li>
                        <span class="step-item__num" aria-hidden="true">3</span>
                        <p class="step-item__title">Wawancara</p>
                        <p class="step-item__desc">Format pilihanmu</p>
                    </li>
                    <li>
                        <span class="step-item__num" aria-hidden="true">4</span>
                        <p class="step-item__title">Penawaran</p>
                        <p class="step-item__desc">Termasuk rencana akomodasi</p>
                    </li>
                </ol>
            </section>
        </div>

        {{-- Kolom Kanan: Kartu Lamar Mudah --}}
        <aside id="form-lamar" aria-labelledby="h-lamar">
            <div class="card card--strong stack">
                <h2 id="h-lamar" style="margin: 0;">Lamar mudah</h2>

                @if (! $job->isOpen())
                    <div class="alert alert--warning" role="status">
                        <span class="alert__icon" aria-hidden="true">!</span>
                        <div class="alert__body">Lowongan ini sudah ditutup dan tidak lagi menerima lamaran baru.</div>
                    </div>
                @elseif ($existingApplication)
                    <div class="alert alert--success" role="status">
                        <span class="alert__icon" aria-hidden="true">✓</span>
                        <div class="alert__body">
                            <strong>Kamu sudah melamar posisi ini.</strong><br>
                            Status saat ini: {{ $existingApplication->statusLabel() }}.
                        </div>
                    </div>
                    <div class="stack stack--sm">
                        @if (Route::has('seeker.dashboard'))
                            <a class="btn btn--block" href="{{ route('seeker.dashboard') }}">Pantau di Lamaran Saya</a>
                        @endif
                        @if (Route::has('applications.cv'))
                            <a class="btn btn--secondary btn--block" href="{{ route('applications.cv', $existingApplication) }}">
                                Unduh CV yang dikirim ({{ $existingApplication->cv_original_name }})
                            </a>
                        @endif
                    </div>
                @elseif (auth()->check() && ! auth()->user()->isSeeker())
                    <div class="alert alert--info" role="note">
                        <span class="alert__icon" aria-hidden="true">i</span>
                        <div class="alert__body">
                            Kamu masuk sebagai <strong>{{ auth()->user()->roleLabel() }}</strong>. Hanya akun Pelamar yang dapat mengirim lamaran kerja.
                        </div>
                    </div>
                @elseif (! auth()->check())
                    <p class="text-muted" style="margin: 0;">
                        Masuk sebagai pelamar untuk mengunggah CV, memilih format wawancara, dan menyertakan kebutuhan akomodasimu.
                    </p>
                    <div class="stack stack--sm">
                        @if (Route::has('login'))
                            <a class="btn btn--block btn--lg" href="{{ route('login') }}">Masuk untuk melamar</a>
                        @else
                            <p class="text-small text-muted">Route login sedang disiapkan tim Auth.</p>
                        @endif
                        @if (Route::has('register'))
                            <a class="btn btn--secondary btn--block" href="{{ route('register') }}">Daftar akun pelamar</a>
                        @endif
                    </div>
                @else
                    @include('partials.form-errors')

                    <form class="form" method="POST" action="{{ route('applications.store', $job) }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="field">
                            <label class="label" for="applicant_name">Nama lengkap</label>
                            <input
                                class="input"
                                type="text"
                                id="applicant_name"
                                value="{{ auth()->user()->name }}"
                                readonly
                                aria-describedby="applicant_name-hint"
                            >
                            <p class="hint text-small" id="applicant_name-hint">Diambil dari profil akunmu.</p>
                        </div>

                        <div class="field">
                            <label class="label" for="cv">
                                CV atau portofolio <span class="required" aria-hidden="true">*</span>
                            </label>
                            <p class="hint text-small" id="cv-hint">PDF, DOC, atau DOCX, maks. 5 MB.</p>
                            <input
                                class="input"
                                type="file"
                                id="cv"
                                name="cv"
                                accept=".pdf,.doc,.docx"
                                required
                                @error('cv') aria-invalid="true" aria-describedby="cv-hint cv-error" @else aria-describedby="cv-hint" @enderror
                            >
                            @error('cv')
                                <p class="field-error" id="cv-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset class="fieldset">
                            <legend>Format wawancara yang kamu inginkan</legend>
                            <div class="stack stack--sm">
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
                                <p class="field-error" id="interview_preference-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="field">
                            <label class="label" for="accommodation_note">
                                Akomodasi lain yang kamu butuhkan <span class="optional">(opsional)</span>
                            </label>
                            <textarea
                                class="textarea"
                                id="accommodation_note"
                                name="accommodation_note"
                                rows="3"
                                style="min-height: 5.5rem;"
                                placeholder="Contoh: waktu tambahan untuk tes, materi dikirim lebih dulu"
                                @error('accommodation_note') aria-invalid="true" aria-describedby="accommodation_note-error" @enderror
                            >{{ old('accommodation_note') }}</textarea>
                            @error('accommodation_note')
                                <p class="field-error" id="accommodation_note-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="cover_letter">
                                Surat pengantar singkat <span class="optional">(opsional)</span>
                            </label>
                            <textarea
                                class="textarea"
                                id="cover_letter"
                                name="cover_letter"
                                rows="3"
                                style="min-height: 5.5rem;"
                                placeholder="Ceritakan singkat pengalaman atau portofoliomu yang relevan"
                                @error('cover_letter') aria-invalid="true" aria-describedby="cover_letter-error" @enderror
                            >{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <p class="field-error" id="cover_letter-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="check">
                            <input
                                type="checkbox"
                                name="share_accommodation"
                                value="1"
                                @checked(old('share_accommodation', true))
                            >
                            <span>Bagikan kebutuhan akomodasi di profil saya ke perekrut ini</span>
                        </label>

                        <button type="submit" class="btn btn--block btn--lg">Kirim lamaran</button>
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
