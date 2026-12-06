@extends('layouts.app')

@section('title', 'Selamat datang')

@section('content')
    <section class="row g-4 align-items-stretch" aria-labelledby="judul-sambutan">
        <div class="col-12 col-lg-7">
            <div class="card card--dark d-flex flex-column gap-3 h-100">
                <h1 id="judul-sambutan">Kerja layak untuk semua orang.</h1>
                <p class="hero__lead">
                    {{ config('app.name') }} menghubungkan penyandang disabilitas dengan perusahaan yang
                    benar-benar siap mengakomodasi. Setiap lowongan wajib mencantumkan fasilitas aksesibilitasnya.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-auto">
                    @if (Route::has('register'))
                        <a class="btn btn--sky btn-info btn-lg btn--lg" href="{{ route('register') }}">Daftar sekarang</a>
                    @endif
                    <a class="btn btn--sky btn-info btn-lg btn--lg" href="{{ route('ui-kit') }}">Lihat UI kit tim</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card d-flex flex-column gap-2 h-100">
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
        </div>
    </section>

    <section class="kit-section section-gap" aria-labelledby="judul-untuk-siapa">
        <h2 id="judul-untuk-siapa">Untuk siapa?</h2>
        <div class="row row-cols-1 row-cols-md-3 g-3">
            <div class="col">
                <article class="stat bg-peach h-100">
                    <h3>Pelamar</h3>
                    <p class="mb-0">Cari lowongan sesuai kebutuhan akomodasi, lamar dengan CV, dan pantau statusnya.</p>
                </article>
            </div>
            <div class="col">
                <article class="stat bg-mint h-100">
                    <h3>Perusahaan</h3>
                    <p class="mb-0">Pasang lowongan beserta fasilitas aksesibilitas, lalu kelola pelamar dengan mudah.</p>
                </article>
            </div>
            <div class="col">
                <article class="stat bg-lavender h-100">
                    <h3>Admin</h3>
                    <p class="mb-0">Verifikasi perusahaan agar hanya lowongan yang valid dan aman yang tampil.</p>
                </article>
            </div>
        </div>
    </section>

    <div class="alert alert--info alert-info" role="note">
        <span class="alert__icon" aria-hidden="true">i</span>
        <div class="alert__body">
            <p>Ini halaman sementara. Halaman daftar lowongan (<code>jobs.index</code>) akan menggantikannya.</p>
        </div>
    </div>
@endsection
