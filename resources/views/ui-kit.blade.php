@extends('layouts.app')

@section('title', 'UI kit')

@php
    $demoErrors = (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag([
        'demo_email' => ['Email wajib diisi.'],
        'demo_cv' => ['CV harus berupa file PDF, DOC, atau DOCX maksimal 5 MB.'],
    ]));

    $colors = [
        ['Ink', '--ink', '#111318'], ['Latar halaman', '--page', '#F5F6F8'], ['Permukaan', '--surface', '#FFFFFF'],
        ['Garis', '--line', '#D6D9E0'], ['Teks sekunder', '--muted', '#4B5563'], ['Sky', '--sky', '#7DD3FC'],
        ['Kuning', '--yellow', '#FDE047'], ['Peach', '--peach', '#FFE1CC'], ['Mint', '--mint', '#CDF3E4'],
        ['Lavender', '--lavender', '#E2DAFB'], ['Blue', '--blue', '#D3E9FB'], ['Pink', '--pink', '#FBDDEB'],
        ['Gray', '--gray', '#E6E8EE'], ['Bahaya', '--danger', '#B42318'],
    ];

    $demoJobs = [
        ['peach', '20 Nov 2026', 'PT Nusantara Digital', 'UI/UX Designer', 'ND', ['Penuh waktu', 'Hybrid'], ['Ramah kursi roda', 'Juru bahasa isyarat', 'Pembaca layar'], 'Rp 9–12 jt / bln', 'Jakarta Selatan'],
        ['mint', '21 Nov 2026', 'Lumbung Commerce', 'Customer Support (Chat)', 'LC', ['Paruh waktu', 'Remote'], ['Kerja remote', 'Jam kerja fleksibel'], 'Rp 5–6 jt / bln', 'Bandung'],
        ['lavender', '19 Nov 2026', 'Bank Arunika', 'Data Entry Specialist', 'BA', ['Kontrak', 'On-site'], ['Toilet disabilitas', 'Meja yang bisa diatur'], 'Rp 6 jt+ / bln', 'Surabaya'],
    ];
@endphp

@section('content')
    <div class="page-head">
        <h1>UI kit (Bootstrap 5.3 + Tema Able)</h1>
        <p>Referensi komponen untuk tim Able. Project ini memakai <strong>Bootstrap 5.3</strong> yang sudah dikustomisasi di <code>public/css/app.css</code>. Kamu bisa memakai grid/komponen Bootstrap (<code>row g-3</code>, <code>col-lg-*</code>, <code>form-control</code>, <code>form-select</code>, <code>btn</code>, <code>table</code>) maupun class tema Able. Coba juga tombol <strong>Aksesibilitas</strong> di header untuk melihat kontras tinggi dan ukuran teks A++.</p>
    </div>

    <nav class="card" aria-label="Isi halaman UI kit">
        <ul class="chips">
            @foreach (['warna' => 'Warna', 'tipografi' => 'Tipografi', 'tombol' => 'Tombol', 'chip' => 'Chip & badge', 'kartu' => 'Kartu', 'lowongan' => 'Kartu lowongan', 'form' => 'Form', 'tabel' => 'Tabel', 'navigasi' => 'Tab & menu', 'pesan' => 'Pesan', 'pagination' => 'Pagination'] as $id => $label)
                <li><a class="tab" href="#{{ $id }}">{{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>

    {{-- Warna --}}
    <section class="kit-section section-gap" id="warna" aria-labelledby="h-warna">
        <h2 id="h-warna">Warna</h2>
        <p class="text-muted">Pakai variabel CSS, bukan kode hex langsung, supaya mode kontras tinggi otomatis bekerja. Contoh: <code>color: var(--muted);</code></p>
        <div class="kit-swatches">
            @foreach ($colors as [$name, $var, $hex])
                <div class="kit-swatch">
                    <div class="kit-swatch__color" style="background: var({{ $var }});"></div>
                    <div class="kit-swatch__info"><strong>{{ $name }}</strong><br><code>{{ $var }}</code><br><code>{{ $hex }}</code></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tipografi --}}
    <section class="kit-section" id="tipografi" aria-labelledby="h-tipografi">
        <h2 id="h-tipografi">Tipografi</h2>
        <div class="card stack stack--sm">
            <p style="font-size: 2.125rem; font-weight: 700; margin: 0;">Heading 1 · 34px (satu per halaman)</p>
            <p style="font-size: 1.5rem; font-weight: 700; margin: 0;">Heading 2 · 24px</p>
            <p style="font-size: 1.3125rem; font-weight: 700; margin: 0;">Heading 3 · 21px</p>
            <p style="margin: 0;">Teks isi · 16px Atkinson Hyperlegible 400</p>
            <p class="text-muted" style="margin: 0;">Teks sekunder · <code>.text-muted</code></p>
            <p class="text-small text-muted" style="margin: 0;">Teks kecil · <code>.text-small</code></p>
        </div>
    </section>

    {{-- Tombol --}}
    <section class="kit-section" id="tombol" aria-labelledby="h-tombol">
        <h2 id="h-tombol">Tombol</h2>
        <div class="card d-flex flex-column gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-dark">Primary</button>
                <button type="button" class="btn btn--secondary btn-outline-dark">Secondary</button>
                <button type="button" class="btn btn--sky btn-info">Sky</button>
                <button type="button" class="btn btn--danger btn-outline-danger">Tolak</button>
                <button type="button" class="btn btn--ghost btn-link">Ghost</button>
                <button type="button" class="btn btn-dark btn-lg btn--lg">Besar</button>
                <button type="button" class="btn btn-dark" disabled>Nonaktif</button>
                <button type="button" class="icon-btn" aria-label="Simpan lowongan" aria-pressed="false">
                    <img src="{{ asset('img/icons/bookmark.svg') }}" width="18" height="18" alt="">
                </button>
                <a class="link" href="#tombol">Tautan tebal</a>
                <a class="link link--danger" href="#tombol">Hapus</a>
            </div>
<pre class="kit-code"><code>&lt;a class="btn btn-dark" href="..."&gt;Detail&lt;/a&gt;
&lt;button type="submit" class="btn btn--secondary btn-outline-dark"&gt;Batal&lt;/button&gt;
&lt;button class="btn btn--sky btn-info"&gt;Tambah&lt;/button&gt;   &lt;button class="btn btn--danger btn-outline-danger"&gt;Tolak&lt;/button&gt;
&lt;!-- tombol ikon wajib punya aria-label --&gt;
&lt;button class="icon-btn" aria-label="Simpan lowongan"&gt;&lt;img src="/img/icons/bookmark.svg" alt=""&gt;&lt;/button&gt;</code></pre>
        </div>
    </section>

    {{-- Chip & badge --}}
    <section class="kit-section" id="chip" aria-labelledby="h-chip">
        <h2 id="h-chip">Chip &amp; badge status</h2>
        <div class="card stack">
            <h3>Chip</h3>
            <ul class="chips">
                <li class="chip">Penuh waktu</li>
                <li class="chip">Hybrid</li>
                <li class="chip chip--soft"><img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt=""> Kerja remote</li>
            </ul>
            <div class="job-card--mint" style="padding: 1rem; border-radius: var(--radius-inner); background: var(--mint);">
                <ul class="chips">
                    <li class="chip chip--accommodation"><img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt=""> Ramah kursi roda</li>
                    <li class="chip chip--accommodation"><img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt=""> Juru bahasa isyarat</li>
                </ul>
            </div>

            <fieldset class="fieldset">
                <legend>Chip pilihan (filter akomodasi)</legend>
                <div class="row">
                    <label class="chip-check"><input type="checkbox" name="demo_acc[]" value="1" checked> Pembaca layar</label>
                    <label class="chip-check"><input type="checkbox" name="demo_acc[]" value="2"> Kerja remote</label>
                    <label class="chip-check"><input type="checkbox" name="demo_acc[]" value="3"> Jam fleksibel</label>
                </div>
            </fieldset>

            <h3>Badge status</h3>
            <div class="row">
                @foreach (['applied', 'in_review', 'interview', 'accepted', 'rejected', 'open', 'closed', 'verified', 'unverified'] as $status)
                    @include('partials.status-badge', ['status' => $status])
                @endforeach
            </div>
<pre class="kit-code"><code>&lt;li class="chip"&gt;Penuh waktu&lt;/li&gt;
&lt;li class="chip chip--accommodation"&gt;&lt;img class="icon--dark" src="/img/icons/check.svg" alt=""&gt; Ramah kursi roda&lt;/li&gt;
&lt;label class="chip-check"&gt;&lt;input type="checkbox" name="accommodations[]" value="1"&gt; Pembaca layar&lt;/label&gt;

@@include('partials.status-badge', ['status' =&gt; $application-&gt;status])
@@include('partials.status-badge', ['status' =&gt; $company-&gt;is_verified ? 'verified' : 'unverified'])</code></pre>
        </div>
    </section>

    {{-- Kartu --}}
    <section class="kit-section" id="kartu" aria-labelledby="h-kartu">
        <h2 id="h-kartu">Kartu &amp; statistik</h2>
        <div class="grid-stats" style="margin-bottom: 1.25rem;">
            <div class="stat bg-peach"><p class="stat__label">Menunggu verifikasi</p><p class="stat__value">3</p></div>
            <div class="stat bg-mint"><p class="stat__label">Perusahaan terverifikasi</p><p class="stat__value">28</p></div>
            <div class="stat bg-lavender"><p class="stat__label">Pelamar terdaftar</p><p class="stat__value">412</p></div>
            <div class="stat bg-blue"><p class="stat__label">Lowongan aktif</p><p class="stat__value">57</p></div>
        </div>

        <div class="layout-aside">
            <article class="card card--strong stack stack--sm">
                <div class="row" style="align-items: flex-start;">
                    <span class="logo-tile bg-peach" aria-hidden="true">ND</span>
                    <div style="flex: 1 1 auto;">
                        <h3 style="margin: 0;">UI/UX Designer</h3>
                        <p class="text-muted" style="margin: 0;">PT Nusantara Digital · Dilamar 24 Nov 2026</p>
                    </div>
                    @include('partials.status-badge', ['status' => 'interview'])
                </div>
                <div class="card__subtle row row--between">
                    <div>
                        <strong>Rabu, 2 Des 2026 · 10.00 WIB</strong>
                        <p class="text-muted text-small" style="margin: 0;">Video call + juru bahasa isyarat</p>
                    </div>
                    <div class="row">
                        <a class="btn" href="#kartu">Lihat jadwal</a>
                        <form method="POST" action="#" data-confirm="Yakin menarik lamaran ini?" onsubmit="return false;">
                            <button type="submit" class="btn btn--danger">Tarik lamaran</button>
                        </form>
                    </div>
                </div>
            </article>

            <aside class="stack">
                <section class="card card--dark stack stack--sm" aria-labelledby="h-wawancara">
                    <h3 id="h-wawancara" style="margin: 0;">Wawancara terdekat</h3>
                    <p class="text-muted" style="margin: 0;">UI/UX Designer · PT Nusantara Digital</p>
                    <div><a class="btn btn--sky" href="#kartu">Tambah ke kalender</a></div>
                </section>
                <section class="card stack stack--sm" aria-labelledby="h-kelengkapan">
                    <h3 id="h-kelengkapan" style="margin: 0;">Kelengkapan profil</h3>
                    <div class="progress" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="Kelengkapan profil">
                        <div class="progress__bar" style="width: 80%;"></div>
                    </div>
                    <p class="text-muted" style="margin: 0;">80% — tambahkan portofolio agar perusahaan lebih yakin.</p>
                </section>
            </aside>
        </div>
<pre class="kit-code"><code>&lt;div class="card"&gt;...&lt;/div&gt;            &lt;!-- kartu putih --&gt;
&lt;div class="card card--strong"&gt;...&lt;/div&gt;  &lt;!-- garis hitam tebal (sorotan) --&gt;
&lt;div class="card card--dark"&gt;...&lt;/div&gt;    &lt;!-- kartu hitam --&gt;
&lt;div class="stat bg-mint"&gt;&lt;p class="stat__label"&gt;Lowongan aktif&lt;/p&gt;&lt;p class="stat__value"&gt;57&lt;/p&gt;&lt;/div&gt;
&lt;span class="logo-tile bg-peach" aria-hidden="true"&gt;ND&lt;/span&gt;
&lt;form method="POST" data-confirm="Yakin?"&gt;  &lt;!-- konfirmasi otomatis lewat app.js --&gt;
Layout: .layout-sidebar (260px + isi), .layout-aside (isi + 340px), .grid-cards, .grid-stats, .stack, .row</code></pre>
    </section>

    {{-- Kartu lowongan --}}
    <section class="kit-section" id="lowongan" aria-labelledby="h-lowongan">
        <h2 id="h-lowongan">Kartu lowongan</h2>
        <p class="text-muted">Sesuai komponen <em>Job card</em> di Figma. Warna panel: <code>.job-card--{{ implode('/', \App\Models\JobListing::PASTELS) }}</code> atau otomatis lewat <code>$job-&gt;pastel()</code>.</p>
        <ul class="grid-cards" style="list-style: none; padding: 0; margin: 0;">
            @foreach ($demoJobs as [$pastel, $date, $company, $title, $initials, $tags, $accs, $salary, $place])
                <li>
                    <article class="job-card job-card--{{ $pastel }}" aria-labelledby="job-{{ $loop->index }}">
                        <div class="job-card__panel">
                            <div class="job-card__top">
                                <span class="job-card__date">{{ $date }}</span>
                                <button type="button" class="icon-btn" aria-label="Simpan lowongan {{ $title }}" aria-pressed="false">
                                    <img src="{{ asset('img/icons/bookmark.svg') }}" width="18" height="18" alt="">
                                </button>
                            </div>
                            <div class="job-card__heading">
                                <div class="job-card__titles">
                                    <p class="job-card__company">{{ $company }}</p>
                                    <h3 class="job-card__title" id="job-{{ $loop->index }}"><a href="#lowongan">{{ $title }}</a></h3>
                                </div>
                                <span class="job-card__logo" aria-hidden="true">{{ $initials }}</span>
                            </div>
                            <ul class="chips" aria-label="Jadwal kerja">
                                @foreach ($tags as $tag)<li class="chip">{{ $tag }}</li>@endforeach
                            </ul>
                            <ul class="chips" aria-label="Akomodasi tersedia">
                                @foreach ($accs as $acc)
                                    <li class="chip chip--accommodation"><img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt=""> {{ $acc }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="job-card__footer">
                            <div class="job-card__meta">
                                <p class="job-card__salary">{{ $salary }}</p>
                                <p class="job-card__place">{{ $place }}</p>
                            </div>
                            <a class="btn" href="#lowongan" aria-label="Detail lowongan {{ $title }}">Detail</a>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
<pre class="kit-code"><code>&lt;article class="job-card job-card--@{{ $job-&gt;pastel() }}" aria-labelledby="job-@{{ $job-&gt;id }}"&gt;
  &lt;div class="job-card__panel"&gt;
    &lt;div class="job-card__top"&gt;
      &lt;span class="job-card__date"&gt;@{{ $job-&gt;created_at-&gt;translatedFormat('d M Y') }}&lt;/span&gt;
      &lt;button class="icon-btn" aria-label="Simpan lowongan @{{ $job-&gt;title }}"&gt;&lt;img src="/img/icons/bookmark.svg" alt=""&gt;&lt;/button&gt;
    &lt;/div&gt;
    &lt;div class="job-card__heading"&gt;
      &lt;div class="job-card__titles"&gt;
        &lt;p class="job-card__company"&gt;@{{ $job-&gt;company-&gt;name }}&lt;/p&gt;
        &lt;h3 class="job-card__title" id="job-@{{ $job-&gt;id }}"&gt;&lt;a href="@{{ route('jobs.show', $job) }}"&gt;@{{ $job-&gt;title }}&lt;/a&gt;&lt;/h3&gt;
      &lt;/div&gt;
      &lt;span class="job-card__logo" aria-hidden="true"&gt;@{{ $job-&gt;company-&gt;initials() }}&lt;/span&gt;
    &lt;/div&gt;
    &lt;ul class="chips" aria-label="Jadwal kerja"&gt;
      &lt;li class="chip"&gt;@{{ $job-&gt;employmentTypeLabel() }}&lt;/li&gt;&lt;li class="chip"&gt;@{{ $job-&gt;workTypeLabel() }}&lt;/li&gt;
    &lt;/ul&gt;
    &lt;ul class="chips" aria-label="Akomodasi tersedia"&gt;
      @@foreach ($job-&gt;accommodations as $acc)
        &lt;li class="chip chip--accommodation"&gt;&lt;img class="icon--dark" src="/img/icons/check.svg" alt=""&gt; @{{ $acc-&gt;name }}&lt;/li&gt;
      @@endforeach
    &lt;/ul&gt;
  &lt;/div&gt;
  &lt;div class="job-card__footer"&gt;
    &lt;div class="job-card__meta"&gt;
      &lt;p class="job-card__salary"&gt;@{{ $job-&gt;salaryLabel() }}&lt;/p&gt;&lt;p class="job-card__place"&gt;@{{ $job-&gt;location }}&lt;/p&gt;
    &lt;/div&gt;
    &lt;a class="btn" href="@{{ route('jobs.show', $job) }}" aria-label="Detail lowongan @{{ $job-&gt;title }}"&gt;Detail&lt;/a&gt;
  &lt;/div&gt;
&lt;/article&gt;</code></pre>
    </section>

    {{-- Form --}}
    <section class="kit-section" id="form" aria-labelledby="h-form">
        <h2 id="h-form">Form</h2>
        <div class="card d-flex flex-column gap-3">
            <p class="text-muted mb-0">Contoh di bawah sengaja menampilkan error validasi (mendukung class Bootstrap <code>.form-control</code>, <code>.form-select</code>, <code>.is-invalid</code>, <code>.invalid-feedback</code>).</p>
            @include('partials.form-errors', ['errors' => $demoErrors, 'autofocus' => false])

            <form class="form" action="#" method="POST" onsubmit="return false;" novalidate>
                <div class="row g-3">
                    <div class="col-12 col-md-6 field">
                        <label class="form-label label" for="demo_name">Nama lengkap</label>
                        <input class="form-control input" type="text" id="demo_name" name="demo_name" value="Dimas Pratama" autocomplete="name">
                    </div>

                    <div class="col-12 col-md-6 field">
                        <label class="form-label label" for="demo_email">Email <span class="required" aria-hidden="true">*</span></label>
                        <input class="form-control input is-invalid" type="email" id="demo_email" name="demo_email" required aria-invalid="true" aria-describedby="demo_email-error" autocomplete="email">
                        <p class="invalid-feedback field-error" id="demo_email-error">Email wajib diisi.</p>
                    </div>

                    <div class="col-12 col-md-6 field">
                        <label class="form-label label" for="demo_work_type">Tipe kerja</label>
                        <select class="form-select select" id="demo_work_type" name="demo_work_type">
                            @foreach (\App\Models\JobListing::WORK_TYPES as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 field">
                        <label class="form-label label" for="demo_cv">CV <span class="optional">(PDF/DOC, maks. 5 MB)</span></label>
                        <input class="form-control input is-invalid" type="file" id="demo_cv" name="demo_cv" accept=".pdf,.doc,.docx" aria-invalid="true" aria-describedby="demo_cv-hint demo_cv-error">
                        <p class="form-text hint" id="demo_cv-hint">CV hanya bisa dilihat perusahaan yang kamu lamar.</p>
                        <p class="invalid-feedback field-error" id="demo_cv-error">CV harus berupa file PDF, DOC, atau DOCX maksimal 5 MB.</p>
                    </div>

                    <div class="col-12 field">
                        <label class="form-label label" for="demo_note">Catatan akomodasi <span class="optional">(opsional)</span></label>
                        <textarea class="form-control textarea" id="demo_note" name="demo_note" aria-describedby="demo_note-hint"></textarea>
                        <p class="form-text hint" id="demo_note-hint">Contoh: saya butuh juru bahasa isyarat saat wawancara.</p>
                    </div>

                    <fieldset class="col-12 fieldset">
                        <legend>Format wawancara</legend>
                        @foreach (\App\Models\Application::INTERVIEW_PREFERENCES as $value => $label)
                            <label class="form-check check"><input class="form-check-input" type="radio" name="demo_pref" value="{{ $value }}" @checked($loop->first)> <span class="form-check-label">{{ $label }}</span></label>
                        @endforeach
                    </fieldset>

                    <div class="col-12">
                        <label class="form-check check"><input class="form-check-input" type="checkbox" name="demo_share" value="1"> <span class="form-check-label">Bagikan info disabilitas &amp; kebutuhan akomodasi ke perusahaan ini</span></label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-dark btn-lg btn--lg">Kirim lamaran</button>
                    <a class="btn btn--secondary btn-outline-dark btn-lg btn--lg" href="#form">Batal</a>
                </div>
            </form>
<pre class="kit-code"><code>@@include('partials.form-errors')
&lt;form class="form" method="POST" action="..." enctype="multipart/form-data"&gt;
  @@csrf
  &lt;div class="row g-3"&gt;
    &lt;div class="col-12 col-md-6 field"&gt;
      &lt;label class="form-label label" for="email"&gt;Email&lt;/label&gt;
      &lt;input class="form-control input @@error('email') is-invalid @@enderror" type="email" id="email" name="email" value="@{{ old('email') }}"
             @@error('email') aria-invalid="true" aria-describedby="email-error" @@enderror&gt;
      @@error('email') &lt;p class="invalid-feedback field-error" id="email-error"&gt;@{{ $message }}&lt;/p&gt; @@enderror
    &lt;/div&gt;
    &lt;div class="col-12 field"&gt; ... &lt;/div&gt;   &lt;!-- selebar penuh --&gt;
  &lt;/div&gt;
  &lt;div class="form-actions"&gt;&lt;button class="btn btn-dark"&gt;Simpan&lt;/button&gt;&lt;/div&gt;
&lt;/form&gt;
Class lain: .form-select (.select), .form-control (.textarea), .form-text (.hint), .form-check (.check), fieldset.fieldset</code></pre>
        </div>
    </section>

    {{-- Tabel --}}
    <section class="kit-section" id="tabel" aria-labelledby="h-tabel">
        <h2 id="h-tabel">Tabel</h2>
        <div class="card">
            <div class="table-wrap">
                <table class="table">
                    <caption class="sr-only">Contoh daftar pelamar</caption>
                    <thead>
                        <tr><th scope="col">Pelamar</th><th scope="col">Dilamar</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ([['Dimas Pratama', 'Jakarta', '24 Nov 2026', 'interview'], ['Budi Santoso', 'Depok', '23 Nov 2026', 'in_review'], ['Sari Wulandari', 'Bekasi', '22 Nov 2026', 'applied']] as [$name, $city, $date, $status])
                            <tr>
                                <td><strong>{{ $name }}</strong><span class="cell-sub">{{ $city }}</span></td>
                                <td>{{ $date }}</td>
                                <td>@include('partials.status-badge', ['status' => $status])</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn--secondary" href="#tabel" aria-label="Unduh CV {{ $name }}">Unduh CV</a>
                                        <form method="POST" action="#" onsubmit="return false;" class="row">
                                            <label class="sr-only" for="status-{{ $loop->index }}">Ubah status {{ $name }}</label>
                                            <select class="select" id="status-{{ $loop->index }}" name="status" style="width: auto;">
                                                @foreach (\App\Models\Application::STATUSES as $value => $label)
                                                    <option value="{{ $value }}" @selected($value === $status)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn">Simpan</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
<pre class="kit-code"><code>&lt;div class="table-wrap"&gt;   &lt;!-- bisa digulir horizontal di layar kecil --&gt;
  &lt;table class="table"&gt;
    &lt;caption class="sr-only"&gt;Daftar pelamar&lt;/caption&gt;
    &lt;thead&gt;&lt;tr&gt;&lt;th scope="col"&gt;Nama&lt;/th&gt;...&lt;/tr&gt;&lt;/thead&gt;
    &lt;tbody&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;Nama&lt;/strong&gt;&lt;span class="cell-sub"&gt;Kota&lt;/span&gt;&lt;/td&gt;&lt;td&gt;&lt;div class="actions"&gt;...&lt;/div&gt;&lt;/td&gt;&lt;/tr&gt;&lt;/tbody&gt;
  &lt;/table&gt;
&lt;/div&gt;</code></pre>
    </section>

    {{-- Tab & menu --}}
    <section class="kit-section" id="navigasi" aria-labelledby="h-navigasi">
        <h2 id="h-navigasi">Tab filter &amp; menu samping</h2>
        <div class="layout-sidebar">
            <nav class="side-nav" aria-label="Contoh menu admin">
                <p class="side-nav__title">Panel admin</p>
                <ul>
                    <li><a href="#navigasi">Ringkasan</a></li>
                    <li><a href="#navigasi" aria-current="page">Verifikasi perusahaan <span class="side-nav__count">3<span class="sr-only"> menunggu</span></span></a></li>
                    <li><a href="#navigasi">Manajemen pengguna</a></li>
                    <li><a href="#navigasi">Kategori pekerjaan</a></li>
                </ul>
            </nav>
            <div class="card">
                <nav aria-label="Contoh filter status lamaran">
                    <ul class="tabs">
                        <li><a class="tab" href="#navigasi" aria-current="page">Semua · 5</a></li>
                        <li><a class="tab" href="#navigasi">Applied · 1</a></li>
                        <li><a class="tab" href="#navigasi">In Review · 1</a></li>
                        <li><a class="tab" href="#navigasi">Interview · 1</a></li>
                    </ul>
                </nav>
                <div class="empty">
                    <h3>Belum ada lamaran</h3>
                    <p>Keadaan kosong memakai <code>.empty</code>.</p>
                    <a class="btn" href="{{ url('/') }}">Cari lowongan</a>
                </div>
            </div>
        </div>
<pre class="kit-code"><code>&lt;ul class="tabs"&gt;&lt;li&gt;&lt;a class="tab" href="?status=" aria-current="page"&gt;Semua&lt;/a&gt;&lt;/li&gt;...&lt;/ul&gt;
&lt;nav class="side-nav" aria-label="Menu admin"&gt;&lt;p class="side-nav__title"&gt;Panel admin&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;a aria-current="page"&gt;...&lt;/a&gt;&lt;/li&gt;&lt;/ul&gt;&lt;/nav&gt;
&lt;div class="empty"&gt;...&lt;/div&gt;</code></pre>
    </section>

    {{-- Pesan --}}
    <section class="kit-section" id="pesan" aria-labelledby="h-pesan">
        <h2 id="h-pesan">Pesan (flash message)</h2>
        <p class="text-muted">Layout otomatis menampilkan <code>session('success' | 'error' | 'warning' | 'info' | 'status')</code>. Cukup <code>return back()-&gt;with('success', 'Profil disimpan.');</code></p>
        <div class="stack stack--sm">
            <div class="alert alert--success"><span class="alert__icon" aria-hidden="true">✓</span><div class="alert__body">Lamaran berhasil dikirim.</div></div>
            <div class="alert alert--error"><span class="alert__icon" aria-hidden="true">✕</span><div class="alert__body">Lamaran gagal dikirim. Coba lagi.</div></div>
            <div class="alert alert--warning"><span class="alert__icon" aria-hidden="true">!</span><div class="alert__body">Perusahaanmu belum terverifikasi, jadi lowongan belum tampil di publik.</div></div>
            <div class="alert alert--info"><span class="alert__icon" aria-hidden="true">i</span><div class="alert__body">Perusahaan biasanya memberi kabar dalam 7 hari.</div></div>
        </div>
    </section>

    {{-- Pagination --}}
    <section class="kit-section" id="pagination" aria-labelledby="h-pagination">
        <h2 id="h-pagination">Pagination</h2>
        <div class="card">
            {{ $demoPaginator->fragment('pagination')->links() }}
        </div>
<pre class="kit-code"><code>// Controller
$jobs = JobListing::open()-&gt;latest()-&gt;paginate(9)-&gt;withQueryString();
// View
@{{ $jobs-&gt;links() }}   // otomatis memakai partials/pagination</code></pre>
    </section>
@endsection
