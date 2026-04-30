<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KLISE') }} - Reset Password</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
        <link rel="stylesheet" href="{{ asset('css/auth/reset-password.css') }}?v={{ filemtime(public_path('css/auth/reset-password.css')) }}">

        @vite(['resources/js/app.js'])
    </head>
    <body class="reset-password-page">
        <main class="login-shell reset-password-shell">
            <section class="login-stage reset-password-stage">
                <aside class="login-visual reset-password-visual" aria-hidden="true">
                    <div class="login-visual__content reset-password-visual__content">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-visual__hero reset-password-visual__hero"
                        >
                    </div>
                </aside>

                <section class="login-panel reset-password-panel">
                    <div class="login-mobile-visual reset-password-mobile-visual" aria-hidden="true">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-mobile-visual__hero reset-password-mobile-visual__hero"
                        >
                    </div>

                    <div class="reset-password-card">
                        <div class="reset-password-card__header">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Logo {{ config('app.name', 'KLISE') }}"
                                class="reset-password-card__logo"
                            >

                            <div class="reset-password-card__intro">
                                <h1>Atur ulang password</h1>
                                <p>Masukkan password baru untuk akun Anda, lalu konfirmasi sekali lagi agar perubahan tersimpan.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('password.store') }}" class="reset-password-form" x-data="{ showPassword: false }">
                            @csrf

                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <label for="email" class="reset-password-field">
                                <span>Email</span>
                                <div class="reset-password-field__control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M3 7l9 6 9-6"></path>
                                    </svg>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $request->email) }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="nama@email.com"
                                    >
                                </div>
                                @error('email')
                                    <small class="reset-password-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label for="password" class="reset-password-field">
                                <span>Password Baru</span>
                                <div class="reset-password-field__control reset-password-field__control--password">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                    <input
                                        id="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Masukkan password baru"
                                    >
                                    <button
                                        type="button"
                                        class="reset-password-field__toggle"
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
                                    <small class="reset-password-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label for="password_confirmation" class="reset-password-field">
                                <span>Konfirmasi Password Baru</span>
                                <div class="reset-password-field__control reset-password-field__control--password">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                    <input
                                        id="password_confirmation"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Ulangi password baru"
                                    >
                                </div>
                                @error('password_confirmation')
                                    <small class="reset-password-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <div class="reset-password-actions">
                                <button type="submit" class="reset-password-button">Simpan Password Baru</button>
                            </div>
                        </form>

                        <div class="reset-password-links">
                            <a href="{{ route('login') }}" class="reset-password-link">Kembali ke login</a>
                        </div>
                    </div>

                    <p class="login-footer reset-password-footer">&copy; {{ date('Y') }} Diskominfo Pagar Alam</p>
                </section>
            </section>
        </main>
    </body>
</html>
