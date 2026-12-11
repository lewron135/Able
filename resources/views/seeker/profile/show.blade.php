@extends('layouts.app')

@section('title', 'Profil saya')

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1>Profil saya</h1>
            <p>Profil lengkap membantu perekrut menyiapkan akomodasi yang tepat untukmu.</p>
        </div>
        <a class="btn btn--primary btn-dark" href="{{ route('seeker.profile.edit') }}">Ubah biodata &amp; akomodasi</a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">

            {{-- Biodata --}}
            <section class="card" aria-labelledby="h-biodata">
                <h2 id="h-biodata" class="h4">{{ $user->name }}</h2>
                <p class="mb-1"><strong>{{ $profile->headline ?: 'Headline belum diisi' }}</strong></p>
                <dl class="mb-3">
                    <dt class="visually-hidden">Email</dt>
                    <dd class="mb-0">{{ $user->email }}</dd>
                    <dt class="visually-hidden">Nomor telepon</dt>
                    <dd class="mb-0">{{ $user->phone ?: 'Nomor telepon belum diisi' }}</dd>
                    <dt class="visually-hidden">Lokasi</dt>
                    <dd class="mb-0">{{ $profile->location ?: 'Lokasi belum diisi' }}</dd>
                </dl>
                <h3 class="h6">Ringkasan diri</h3>
                <p class="mb-0">{!! nl2br(e($profile->about ?: 'Belum ada ringkasan diri.')) !!}</p>
            </section>

            {{-- Pengalaman --}}
            <section class="card" aria-labelledby="h-pengalaman">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h2 id="h-pengalaman" class="h4 mb-0">Pengalaman kerja</h2>
                    <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.experiences.create') }}">Tambah pengalaman</a>
                </div>
                @forelse ($user->experiences as $exp)
                    <article class="border-top pt-3 mt-3" aria-labelledby="exp-{{ $exp->id }}">
                        <h3 class="h6 mb-0" id="exp-{{ $exp->id }}">{{ $exp->title }} · {{ $exp->company_name }}</h3>
                        <p class="text-muted mb-1">{{ $exp->periodLabel() }}</p>
                        @if ($exp->description)
                            <p class="mb-2">{!! nl2br(e($exp->description)) !!}</p>
                        @endif
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.experiences.edit', $exp) }}">
                                Ubah<span class="visually-hidden"> pengalaman {{ $exp->title }} di {{ $exp->company_name }}</span>
                            </a>
                            <form method="POST" action="{{ route('seeker.experiences.destroy', $exp) }}"
                                  onsubmit="return confirm('Hapus pengalaman ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger btn-outline-danger" type="submit">
                                    Hapus<span class="visually-hidden"> pengalaman {{ $exp->title }} di {{ $exp->company_name }}</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="mb-0">Belum ada pengalaman kerja. Fresh graduate? Tidak masalah, lewati bagian ini.</p>
                @endforelse
            </section>

            {{-- Pendidikan --}}
            <section class="card" aria-labelledby="h-pendidikan">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h2 id="h-pendidikan" class="h4 mb-0">Riwayat pendidikan</h2>
                    <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.educations.create') }}">Tambah pendidikan</a>
                </div>
                @forelse ($user->educations as $edu)
                    <article class="border-top pt-3 mt-3" aria-labelledby="edu-{{ $edu->id }}">
                        <h3 class="h6 mb-0" id="edu-{{ $edu->id }}">{{ $edu->institution }}</h3>
                        <p class="mb-0">{{ collect([$edu->degree, $edu->field_of_study])->filter()->implode(' · ') }}</p>
                        @if ($edu->start_year || $edu->end_year)
                            <p class="text-muted mb-2">{{ $edu->periodLabel() }}</p>
                        @endif
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.educations.edit', $edu) }}">
                                Ubah<span class="visually-hidden"> pendidikan di {{ $edu->institution }}</span>
                            </a>
                            <form method="POST" action="{{ route('seeker.educations.destroy', $edu) }}"
                                  onsubmit="return confirm('Hapus riwayat pendidikan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger btn-outline-danger" type="submit">
                                    Hapus<span class="visually-hidden"> pendidikan di {{ $edu->institution }}</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="mb-0">Belum ada riwayat pendidikan.</p>
                @endforelse
            </section>

            {{-- Keahlian --}}
            <section class="card" aria-labelledby="h-keahlian">
                <h2 id="h-keahlian" class="h4">Keahlian</h2>
                @if (count($profile->skillList()))
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        @foreach ($profile->skillList() as $i => $skill)
                            <li class="d-flex flex-wrap align-items-center gap-2">
                                <span class="chip chip--soft">{{ $skill }}</span>
                                <a class="btn btn--secondary btn-outline-dark" href="{{ route('seeker.skills.edit', $i) }}">
                                    Ubah<span class="visually-hidden"> keahlian {{ $skill }}</span>
                                </a>
                                <form method="POST" action="{{ route('seeker.skills.destroy', $i) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn--danger btn-outline-danger" type="submit">
                                        Hapus<span class="visually-hidden"> keahlian {{ $skill }}</span>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Belum ada keahlian.</p>
                @endif

                <form method="POST" action="{{ route('seeker.skills.store') }}" class="form" novalidate>
                    @csrf
                    <div class="field">
                        <label class="label form-label" for="skill">Tambah keahlian</label>
                        <div class="d-flex flex-wrap gap-2">
                            <input class="input form-control" style="flex:1 1 14rem" type="text" id="skill" name="skill"
                                   value="{{ old('skill') }}" maxlength="60" aria-describedby="skill-hint{{ $errors->has('skill') ? ' skill-error' : '' }}"
                                   @error('skill') aria-invalid="true" @enderror>
                            <button class="btn btn--primary btn-dark" type="submit">Tambah</button>
                        </div>
                        <p class="hint form-text" id="skill-hint">Satu keahlian per isian, mis. Microsoft Excel. Tanpa tanda koma.</p>
                        @error('skill') <p class="field-error invalid-feedback" id="skill-error">{{ $message }}</p> @enderror
                    </div>
                </form>
            </section>
        </div>

        <aside class="col-12 col-lg-4 d-flex flex-column gap-4" aria-label="Kelengkapan dan privasi profil">
            <section class="card" aria-labelledby="h-kelengkapan">
                <h2 id="h-kelengkapan" class="h5">Kelengkapan profil</h2>
                <div class="progress" role="progressbar" aria-label="Kelengkapan profil {{ $completion['percent'] }} persen"
                     aria-valuenow="{{ $completion['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress__bar" style="width: {{ $completion['percent'] }}%;"></div>
                </div>
                <p class="mt-2"><strong>{{ $completion['percent'] }}%</strong> lengkap</p>
                <ul class="list-unstyled mb-0">
                    @foreach ($completion['items'] as $label => $done)
                        <li>
                            <span aria-hidden="true">{{ $done ? '✔' : '○' }}</span>
                            {{ $label }}
                            <span class="visually-hidden">: {{ $done ? 'sudah diisi' : 'belum diisi' }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="card" aria-labelledby="h-akomodasi">
                <h2 id="h-akomodasi" class="h5">Akomodasi &amp; disabilitas</h2>
                <p class="mb-1"><strong>Jenis disabilitas:</strong> {{ $profile->disability_type ?: 'Tidak diisi' }}</p>
                <p class="mb-2"><strong>Privasi:</strong> {{ $profile->visibilityLabel() }}</p>
                @if ($user->accommodations->isNotEmpty())
                    <ul class="chips" aria-label="Kebutuhan akomodasi">
                        @foreach ($user->accommodations as $acc)
                            <li class="chip chip--accommodation">{{ $acc->name }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-0">Belum memilih kebutuhan akomodasi.</p>
                @endif
            </section>
        </aside>
    </div>
@endsection
