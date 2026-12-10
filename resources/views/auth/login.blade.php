@extends('layouts.app')

@section('title', 'Masuk')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
    <div class="auth">
        <div class="auth__decor" aria-hidden="true"><span></span><span></span><span></span></div>

        <section class="auth__card" aria-labelledby="judul-masuk">
            <div class="auth__head">
                <div class="auth__logo" aria-hidden="true">{{ mb_substr(trim(config('app.name'), '[] '), 0, 1) }}</div>
                <div>
                    <h1 id="judul-masuk">Selamat datang kembali</h1>
                    <p>Masuk ke akun {{ config('app.name') }} kamu.</p>
                </div>
            </div>

            @include('partials.form-errors')

            <form class="form" method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input
                        class="input"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                    @error('email')
                        <p class="field-error" id="email-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="pw-field">
                        <input
                            class="input"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        >
                        @include('auth.partials.password-toggle', ['target' => 'password'])
                    </div>
                    @error('password')
                        <p class="field-error" id="password-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="btn btn--block btn--lg">Masuk</button>
            </form>

            <hr class="auth__divider">

            <div class="auth__alt">
                <p>Belum punya akun?</p>
                <a class="btn btn--secondary btn--block btn--lg" href="{{ route('register') }}">Daftar gratis</a>
            </div>

            <p class="auth__help">Lupa password atau butuh bantuan? Hubungi admin {{ config('app.name') }}.</p>
        </section>

        {{-- Bantuan saat demo/pengujian, hanya tampil di environment lokal --}}
        @if (app()->environment('local'))
            <div class="card__subtle stack stack--sm" style="position: relative; max-width: 34rem; margin: 1.5rem auto 0;">
                <p class="text-small" style="margin: 0;"><strong>Akun demo (khusus lokal)</strong> — password: <code>password</code></p>
                <ul class="text-small" style="margin: 0;">
                    <li>Pelamar: <code>dimas@setara.test</code></li>
                    <li>Perusahaan: <code>hr@nusantaradigital.test</code></li>
                    <li>Admin: <code>admin@setara.test</code></li>
                </ul>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
