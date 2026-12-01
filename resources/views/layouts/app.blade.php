{{--
    Layout utama [NAMA_APP].

    Pemakaian di halaman:
        @extends('layouts.app')
        @section('title', 'Judul halaman')             -> wajib, tampil di tab browser
        @section('subheader') ... @endsection          -> opsional: bar gelap di bawah menu (mis. filter lowongan)
        @section('content')
            <h1>Judul halaman</h1>                     -> satu <h1> per halaman
            ...
        @endsection
        @push('scripts') <script>...</script> @endpush -> opsional

    Flash message otomatis tampil dari session: success, error, warning, info, status.
    Contoh di controller: return redirect()->route('...')->with('success', 'Lamaran terkirim.');
--}}
@php
    $user = auth()->user();
    $appName = config('app.name');

    // Menu utama per peran. Item hanya muncul kalau route-nya sudah dibuat.
    // [label, nama route, pola routeIs untuk menandai menu aktif]
    $menu = [['Cari kerja', Route::has('jobs.index') ? 'jobs.index' : 'home', ['home', 'jobs.*']]];
    if ($user?->isSeeker()) {
        $menu[] = ['Lamaran saya', 'seeker.dashboard', ['seeker.dashboard']];
        $menu[] = ['Profil', 'seeker.profile.edit', ['seeker.profile.*']];
    } elseif ($user?->isEmployer()) {
        $menu[] = ['Dashboard', 'employer.dashboard', ['employer.dashboard', 'employer.applicants']];
        $menu[] = ['Lowongan saya', 'employer.jobs.index', ['employer.jobs.*']];
        $menu[] = ['Profil perusahaan', 'employer.profile.edit', ['employer.profile.*']];
    } elseif ($user?->isAdmin()) {
        $menu[] = ['Dashboard', 'admin.dashboard', ['admin.dashboard']];
        $menu[] = ['Pengguna', 'admin.users.index', ['admin.users.*']];
        $menu[] = ['Kategori', 'admin.categories.index', ['admin.categories.*']];
    }
    $menu = array_filter($menu, fn ($item) => Route::has($item[1]));

    $flashTypes = [
        'success' => ['role' => 'status', 'icon' => '✓', 'label' => 'Berhasil'],
        'status'  => ['role' => 'status', 'icon' => '✓', 'label' => 'Info', 'class' => 'success'],
        'info'    => ['role' => 'status', 'icon' => 'i', 'label' => 'Info'],
        'warning' => ['role' => 'alert',  'icon' => '!', 'label' => 'Perhatian'],
        'error'   => ['role' => 'alert',  'icon' => '✕', 'label' => 'Gagal'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') — @endif{{ $appName }}</title>
    <meta name="description" content="@yield('description', 'Portal lowongan kerja inklusif untuk penyandang disabilitas.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    {{-- Sengaja tanpa defer: memasang preferensi kontras/ukuran teks sebelum halaman tergambar --}}
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <header class="site-header">
        <nav class="navbar" aria-label="Menu utama">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand__mark" aria-hidden="true">{{ mb_substr(trim($appName, '[] '), 0, 1) }}</span>
                <span>{{ $appName }}</span>
            </a>

            <ul class="nav-menu">
                @foreach ($menu as [$label, $routeName, $patterns])
                    <li>
                        <a href="{{ route($routeName) }}" @if (request()->routeIs(...$patterns)) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="nav-actions">
                <button type="button" class="btn-nav" id="a11y-toggle" aria-expanded="true" aria-controls="a11y-panel">
                    <img src="{{ asset('img/icons/aksesibilitas.svg') }}" width="20" height="20" alt="" aria-hidden="true">
                    <span class="btn-nav__text">Aksesibilitas</span>
                </button>

                @auth
                    <span class="avatar" title="{{ $user->name }} ({{ $user->roleLabel() }})">
                        <span aria-hidden="true">{{ $user->initials() }}</span>
                        <span class="sr-only">Masuk sebagai {{ $user->name }}, {{ $user->roleLabel() }}</span>
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-nav">Keluar</button>
                        </form>
                    @endif
                @else
                    @if (Route::has('login'))
                        <a class="btn-nav" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="btn-nav btn-nav--solid" href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
                    @endif
                @endauth
            </div>
        </nav>

        @hasSection('subheader')
            <div class="subheader">
                <div class="subheader__inner">
                    @yield('subheader')
                </div>
            </div>
        @endif
    </header>

    {{-- Panel aksesibilitas: dikendalikan public/js/app.js, pilihan disimpan di localStorage --}}
    <section class="a11y-panel" id="a11y-panel" aria-label="Pengaturan aksesibilitas">
        <div class="a11y-panel__inner">
            <fieldset class="a11y-panel__group">
                <legend>Ukuran teks</legend>
                <button type="button" class="size-btn" data-size="normal" aria-pressed="true">
                    <span aria-hidden="true">A</span><span class="sr-only">Ukuran teks normal</span>
                </button>
                <button type="button" class="size-btn" data-size="large" aria-pressed="false">
                    <span aria-hidden="true">A+</span><span class="sr-only">Ukuran teks besar</span>
                </button>
                <button type="button" class="size-btn" data-size="xlarge" aria-pressed="false">
                    <span aria-hidden="true">A++</span><span class="sr-only">Ukuran teks sangat besar</span>
                </button>
            </fieldset>

            <button type="button" class="switch" id="contrast-switch" role="switch" aria-checked="false">
                <span class="switch__track" aria-hidden="true"></span>
                <span>Kontras tinggi</span>
            </button>

            <p class="a11y-panel__note">Semua fitur bisa dipakai dengan keyboard dan pembaca layar.</p>
        </div>
        <p class="sr-only" id="a11y-live" role="status" aria-live="polite"></p>
    </section>

    <main id="konten" class="main" tabindex="-1">
        <div class="container">
            <div class="flash-area">
                @foreach ($flashTypes as $key => $cfg)
                    @if (session($key))
                        <div class="alert alert--{{ $cfg['class'] ?? $key }}" role="{{ $cfg['role'] }}">
                            <span class="alert__icon" aria-hidden="true">{{ $cfg['icon'] }}</span>
                            <div class="alert__body">
                                <span class="sr-only">{{ $cfg['label'] }}:</span>
                                {{ session($key) }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>{{ $appName }} · Portal lowongan kerja inklusif · Mendukung SDG 8: Pekerjaan Layak dan Pertumbuhan Ekonomi.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
