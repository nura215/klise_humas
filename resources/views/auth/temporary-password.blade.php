<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KLISE') }} - Ganti Password Sementara</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
        <link rel="stylesheet" href="{{ asset('css/auth/temporary-password.css') }}?v={{ filemtime(public_path('css/auth/temporary-password.css')) }}">

        @vite(['resources/js/app.js'])
    </head>
    <body class="temp-password-page">
        <main class="login-shell temp-password-shell">
            <section class="login-stage temp-password-stage">
                <aside class="login-visual temp-password-visual" aria-hidden="true">
                    <div class="login-visual__content temp-password-visual__content">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-visual__hero temp-password-visual__hero"
                        >
                    </div>
                </aside>

                <section class="login-panel temp-password-panel">
                    <div class="login-mobile-visual temp-password-mobile-visual" aria-hidden="true">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-mobile-visual__hero temp-password-mobile-visual__hero"
                        >
                    </div>

                    <div class="temp-password-card">
                        <div class="temp-password-card__header">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Logo {{ config('app.name', 'KLISE') }}"
                                class="temp-password-card__logo"
                            >
                            <div class="temp-password-card__intro">
                                <h2>Ganti password sementara</h2>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('password.temporary.update') }}" class="temp-password-form" x-data="{ showPassword: false }">
                            @csrf
                            @method('PUT')

                            <label class="temp-password-field">
                                <span>Password Baru</span>
                                <div class="temp-password-field__control">
                                    <input
                                        id="password"
                                        name="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        autocomplete="new-password"
                                        placeholder="Masukkan password baru"
                                        required
                                        autofocus
                                    >
                                    <button
                                        type="button"
                                        class="temp-password-field__toggle"
                                        x-on:click="showPassword = !showPassword"
                                        x-bind:aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                    >
                                        <svg x-show="!showPassword" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12Z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        <svg x-show="showPassword" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 3l18 18"></path>
                                            <path d="M10.58 10.58A2 2 0 0 0 12 14a2 2 0 0 0 1.42-.58"></path>
                                            <path d="M9.88 5.09A10.94 10.94 0 0 1 12 5c5 0 9.27 3.11 11 7"></path>
                                            <path d="M6.71 6.72A11.57 11.57 0 0 0 1 12c1.73 3.89 6 7 11 7a10.9 10.9 0 0 0 5.29-1.28"></path>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <small class="temp-password-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="temp-password-field">
                                <span>Konfirmasi Password Baru</span>
                                <div class="temp-password-field__control">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        autocomplete="new-password"
                                        placeholder="Ulangi password baru"
                                        required
                                    >
                                </div>
                            </label>

                            <div class="temp-password-actions">
                                <button type="submit" class="temp-password-button">Simpan dan Lanjutkan</button>
                            </div>
                        </form>
                    </div>

                    <p class="login-footer temp-password-footer">&copy; {{ date('Y') }} Diskominfo Pagar Alam</p>
                </section>
            </section>
        </main>
    </body>
</html>
