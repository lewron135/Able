{{--
    Layout utama Able (Bootstrap 5.3 + tema aksesibel Able).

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
    $appName = config('app.name', 'Able');

    // Menu utama per peran. Item hanya muncul kalau route-nya sudah dibuat.
    // [label, nama route, pola routeIs untuk menandai menu aktif]
    // Perusahaan tidak mencari kerja, jadi menunya langsung mulai dari dashboard.
    $menu = [['Beranda', 'home', ['home']]];
    if (! $user?->isEmployer()) {
        $menu[] = ['Cari kerja', 'jobs.index', ['jobs.*']];
    }
    $profileRoute = $user?->isSeeker() ? 'seeker.profile.show' : ($user?->isEmployer() ? 'employer.profile.edit' : null);
    if ($user?->isSeeker()) {
        $menu[] = ['Lamaran saya', 'seeker.dashboard', ['seeker.dashboard']];
        $menu[] = ['Tersimpan', 'seeker.saved.index', ['seeker.saved.*']];
        $menu[] = ['Profil', 'seeker.profile.show', ['seeker.profile.*', 'seeker.experiences.*', 'seeker.educations.*', 'seeker.skills.*']];
    } elseif ($user?->isEmployer()) {
        $menu[] = ['Dashboard', 'employer.dashboard', ['employer.dashboard', 'employer.applicants']];
        $menu[] = ['Lowongan saya', 'employer.jobs.index', ['employer.jobs.*']];
        $menu[] = ['Profil perusahaan', 'employer.profile.edit', ['employer.profile.*']];
    } elseif ($user?->isAdmin()) {
        $menu[] = ['Dashboard', 'admin.dashboard', ['admin.dashboard']];
        $menu[] = ['Perusahaan', 'admin.companies.index', ['admin.companies.*']];
        $menu[] = ['Pengguna', 'admin.users.index', ['admin.users.*']];
        $menu[] = ['Kategori', 'admin.categories.index', ['admin.categories.*']];
    }
    $menu = array_filter($menu, fn ($item) => Route::has($item[1]));

    $flashTypes = [
        'success' => ['role' => 'status', 'icon' => '✓', 'label' => 'Berhasil', 'bs' => 'success'],
        'status'  => ['role' => 'status', 'icon' => '✓', 'label' => 'Info', 'class' => 'success', 'bs' => 'success'],
        'info'    => ['role' => 'status', 'icon' => 'i', 'label' => 'Info', 'bs' => 'info'],
        'warning' => ['role' => 'alert',  'icon' => '!', 'label' => 'Perhatian', 'bs' => 'warning'],
        'error'   => ['role' => 'alert',  'icon' => '✕', 'label' => 'Gagal', 'bs' => 'danger'],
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

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&family=Lexend:wght@700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    {{-- Sengaja tanpa defer: memasang preferensi kontras/ukuran teks sebelum halaman tergambar --}}
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <header class="site-header">
        <nav class="navbar" aria-label="Menu utama">
            <a class="brand navbar-brand" href="{{ url('/') }}" aria-label="{{ $appName }}">
                @include('partials.logo-mark', ['class' => 'brand__mark'])
                <span class="wordmark" aria-hidden="true">{{ mb_strtolower($appName) }}<span class="wordmark__dot">.</span></span>
            </a>

            <ul class="nav-menu navbar-nav flex-row">
                @foreach ($menu as [$label, $routeName, $patterns])
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route($routeName) }}" @if (request()->routeIs(...$patterns)) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="nav-actions d-flex align-items-center">
                <button type="button" class="btn-nav" id="a11y-toggle" aria-expanded="true" aria-controls="a11y-panel">
                    <img src="{{ asset('img/icons/aksesibilitas.svg') }}" width="20" height="20" alt="" aria-hidden="true">
                    <span class="btn-nav__text">Aksesibilitas</span>
                </button>

                @auth
                    @if ($profileRoute)
                        <a class="avatar" href="{{ route($profileRoute) }}" title="Buka profil {{ $user->name }}">
                            <span aria-hidden="true">{{ $user->initials() }}</span>
                            <span class="sr-only visually-hidden">Buka profil, masuk sebagai {{ $user->name }}, {{ $user->roleLabel() }}</span>
                        </a>
                    @else
                        <span class="avatar" title="{{ $user->name }} ({{ $user->roleLabel() }})">
                            <span aria-hidden="true">{{ $user->initials() }}</span>
                            <span class="sr-only visually-hidden">Masuk sebagai {{ $user->name }}, {{ $user->roleLabel() }}</span>
                        </span>
                    @endif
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
                    <span aria-hidden="true">A</span><span class="sr-only visually-hidden">Ukuran teks normal</span>
                </button>
                <button type="button" class="size-btn" data-size="large" aria-pressed="false">
                    <span aria-hidden="true">A+</span><span class="sr-only visually-hidden">Ukuran teks besar</span>
                </button>
                <button type="button" class="size-btn" data-size="xlarge" aria-pressed="false">
                    <span aria-hidden="true">A++</span><span class="sr-only visually-hidden">Ukuran teks sangat besar</span>
                </button>
            </fieldset>

            <button type="button" class="switch" id="contrast-switch" role="switch" aria-checked="false">
                <span class="switch__track" aria-hidden="true"></span>
                <span>Kontras tinggi</span>
            </button>

            <p class="a11y-panel__note">Semua fitur bisa dipakai dengan keyboard dan pembaca layar.</p>
        </div>
        <p class="sr-only visually-hidden" id="a11y-live" role="status" aria-live="polite"></p>
    </section>

    <main id="konten" class="main" tabindex="-1">
        <div class="container">
            <div class="flash-area">
                @foreach ($flashTypes as $key => $cfg)
                    @if (session($key))
                        <div class="alert alert--{{ $cfg['class'] ?? $key }} alert-{{ $cfg['bs'] }}" role="{{ $cfg['role'] }}">
                            <span class="alert__icon" aria-hidden="true">{{ $cfg['icon'] }}</span>
                            <div class="alert__body">
                                <span class="sr-only visually-hidden">{{ $cfg['label'] }}:</span>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
