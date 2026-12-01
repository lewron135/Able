@extends('layouts.app')

@section('title', 'Selamat datang')

@section('content')
    <section class="hero" aria-labelledby="judul-sambutan">
        <div class="card card--dark stack">
            <h1 id="judul-sambutan">Kerja layak untuk semua orang.</h1>
            <p class="hero__lead">
                {{ config('app.name') }} menghubungkan penyandang disabilitas dengan perusahaan yang
                benar-benar siap mengakomodasi. Setiap lowongan wajib mencantumkan fasilitas aksesibilitasnya.
            </p>
            <div class="row">
                @if (Route::has('register'))
                    <a class="btn btn--sky btn--lg" href="{{ route('register') }}">Daftar sekarang</a>
                @endif
                <a class="btn btn--sky btn--lg" href="{{ route('ui-kit') }}">Lihat UI kit tim</a>
            </div>
        </div>

        <div class="card stack stack--sm">
            <h2>Akomodasi yang bisa kamu cari</h2>
            <p class="text-muted">Data dari <code>AccommodationSeeder</code>.</p>
            <ul class="chips">
                @forelse ($accommodations as $accommodation)
                    <li class="chip chip--soft">
                        <img class="icon--dark" src="{{ asset('img/icons/check.svg') }}" width="14" height="14" alt="">
                        {{ $accommodation->name }}
                    </li>
                @empty
                    <li class="text-muted">Belum ada data. Jalankan <code>php artisan migrate --seed</code>.</li>
                @endforelse
            </ul>
        </div>
    </section>

    <section class="kit-section section-gap" aria-labelledby="judul-untuk-siapa">
        <h2 id="judul-untuk-siapa">Untuk siapa?</h2>
        <div class="grid-cards">
            <article class="stat bg-peach">
                <h3>Pelamar</h3>
                <p>Cari lowongan sesuai kebutuhan akomodasi, lamar dengan CV, dan pantau statusnya.</p>
            </article>
            <article class="stat bg-mint">
                <h3>Perusahaan</h3>
                <p>Pasang lowongan beserta fasilitas aksesibilitas, lalu kelola pelamar dengan mudah.</p>
            </article>
            <article class="stat bg-lavender">
                <h3>Admin</h3>
                <p>Verifikasi perusahaan agar hanya lowongan yang valid dan aman yang tampil.</p>
            </article>
        </div>
    </section>

    <div class="alert alert--info" role="note">
        <span class="alert__icon" aria-hidden="true">i</span>
        <div class="alert__body">
            <p>Ini halaman sementara. Halaman daftar lowongan (<code>jobs.index</code>) akan menggantikannya.</p>
        </div>
    </div>
@endsection
