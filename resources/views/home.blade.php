@extends('layouts.app')

@section('title', 'Tentang Able')
@section('description', 'Able adalah portal lowongan kerja yang menunjukkan akomodasi tiap tempat kerja untuk penyandang disabilitas.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endpush

@php
    $user = auth()->user();
    // Tombol utama mengikuti siapa yang sedang membuka halaman.
    [$ctaUrl, $ctaLabel] = match (true) {
        (bool) $user?->isEmployer() => [route('employer.dashboard'), 'Buka dashboard perusahaan'],
        (bool) $user?->isAdmin() => [route('admin.dashboard'), 'Buka dashboard admin'],
        default => [route('jobs.index'), 'Cari lowongan'],
    };
@endphp

@section('content')
    <div class="landing">
        <section class="card card--dark landing-hero" aria-labelledby="judul-utama">
            <div class="landing-hero__text">
                <h1 id="judul-utama" lang="en">Anything is possible with Able<span class="landing-dot">.</span></h1>
                <p class="landing-lead">
                    Portal lowongan kerja inklusif untuk penyandang disabilitas. Sebelum melamar, kamu sudah tahu
                    tempat kerja mana yang benar-benar siap mengakomodasi kebutuhanmu.
                </p>
                <div class="landing-actions">
                    <a class="btn btn--sky btn--lg" data-cta="utama" href="{{ $ctaUrl }}">{{ $ctaLabel }}</a>
                    @guest
                        <a class="btn landing-btn-light btn--lg" href="{{ route('register') }}">Daftar gratis</a>
                    @endguest
                </div>
            </div>
            <figure class="landing-figure">
                <img src="{{ asset('img/landing/tim-kantor.jpg') }}" width="800" height="450"
                     alt="Lima rekan kerja tertawa bersama di kantor, salah satunya menggunakan kursi roda.">
            </figure>
        </section>

        <section aria-labelledby="judul-kenapa">
            <h2 id="judul-kenapa">Kenapa Able ada</h2>
            <p class="landing-intro">
                Info fasilitas jarang dicantumkan di lowongan, dan proses melamar sering tidak aksesibel.
                Able menjawab dua hal itu.
            </p>
            <div class="grid-cards">
                <article class="stat bg-peach">
                    <h3>Akomodasi ditulis terang</h3>
                    <p class="mb-0">Setiap lowongan wajib mencantumkan akomodasi yang tersedia, dan bisa kamu saring sesuai kebutuhan.</p>
                </article>
                <article class="stat bg-mint">
                    <h3>Perusahaan diverifikasi</h3>
                    <p class="mb-0">Lowongan baru tampil setelah admin memverifikasi perusahaannya.</p>
                </article>
                <article class="stat bg-lavender">
                    <h3>Kamu yang memegang privasi</h3>
                    <p class="mb-0">Info disabilitas tidak wajib diisi. Kamu yang memutuskan apakah akan dibagikan ke perekrut.</p>
                </article>
            </div>
        </section>

        <section class="card" aria-labelledby="judul-akomodasi">
            <h2 id="judul-akomodasi">Saring berdasarkan akomodasi</h2>
            <ul class="chips" aria-label="Akomodasi yang bisa disaring">
                @foreach ($accommodations as $accommodation)
                    <li class="chip chip--soft">{{ $accommodation->name }}</li>
                @endforeach
            </ul>
        </section>

        <section class="landing-split" aria-labelledby="judul-pelamar">
            <figure class="landing-figure">
                <img src="{{ asset('img/landing/barista.jpg') }}" width="1200" height="800" loading="lazy"
                     alt="Seorang pekerja bercelemek sedang membersihkan mesin kopi.">
            </figure>
            <div>
                <h2 id="judul-pelamar">Untuk pelamar</h2>
                <ol class="landing-steps">
                    <li><strong>Lengkapi profil.</strong> Keahlian, pengalaman, pendidikan, dan kebutuhan akomodasimu.</li>
                    <li><strong>Cari dan saring.</strong> Berdasarkan posisi, lokasi, tipe kerja, dan akomodasi.</li>
                    <li><strong>Lamar.</strong> Unggah CV dan pilih format wawancara: video dengan juru bahasa isyarat, chat teks, atau tatap muka.</li>
                    <li><strong>Pantau.</strong> Lihat status lamaranmu dan simpan lowongan yang menarik.</li>
                </ol>
            </div>
        </section>

        <section class="card" aria-labelledby="judul-perusahaan">
            <h2 id="judul-perusahaan">Untuk perusahaan</h2>
            <ol class="landing-steps landing-steps--row">
                <li><strong>Daftar</strong> dan lengkapi profil perusahaan.</li>
                <li><strong>Tunggu verifikasi</strong> dari admin Able.</li>
                <li><strong>Pasang lowongan</strong> beserta akomodasi yang tersedia.</li>
                <li><strong>Kelola pelamar:</strong> unduh CV dan perbarui status lamaran.</li>
            </ol>
        </section>

        <section class="card card--dark" aria-labelledby="judul-akses">
            <h2 id="judul-akses">Dirancang untuk diakses semua orang</h2>
            <ul class="landing-access">
                <li>Mode kontras tinggi</li>
                <li>Tiga ukuran teks: A, A+, A++</li>
                <li>Bisa dipakai dengan keyboard</li>
                <li>Label untuk pembaca layar</li>
            </ul>
            <p class="mb-0">Tombol <strong>Aksesibilitas</strong> ada di bagian atas setiap halaman.</p>
        </section>

        <section class="landing-closing" aria-labelledby="judul-mulai">
            <h2 id="judul-mulai">Mulai dari sini</h2>
            <p class="landing-intro">Able mendukung SDG 8: Pekerjaan Layak dan Pertumbuhan Ekonomi.</p>
            <div class="landing-actions">
                <a class="btn btn-dark btn--lg" href="{{ $ctaUrl }}">{{ $ctaLabel }}</a>
                @guest
                    <a class="btn btn--secondary btn-outline-dark btn--lg" href="{{ route('register') }}">Daftar gratis</a>
                @endguest
            </div>
        </section>    </div>
@endsection
