<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KLISE') }} - Lupa Password</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
        <link rel="stylesheet" href="{{ asset('css/auth/forgot-password.css') }}?v={{ filemtime(public_path('css/auth/forgot-password.css')) }}">

        @vite(['resources/js/app.js'])
    </head>
    <body class="forgot-password-page">
        <main class="login-shell forgot-password-shell">
            <section class="login-stage forgot-password-stage">
                <aside class="login-visual forgot-password-visual" aria-hidden="true">
                    <div class="login-visual__content forgot-password-visual__content">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-visual__hero forgot-password-visual__hero"
                        >
                    </div>
                </aside>

                <section class="login-panel forgot-password-panel">
                    <div class="login-mobile-visual forgot-password-mobile-visual" aria-hidden="true">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-mobile-visual__hero forgot-password-mobile-visual__hero"
                        >
                    </div>

                    <div class="forgot-password-card">
                        <div class="forgot-password-card__header">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Logo {{ config('app.name', 'KLISE') }}"
                                class="forgot-password-card__logo"
                            >

                            <div class="forgot-password-card__intro">
                                <h1>Lupa password?</h1>
                                <p>Masukkan email akun Anda. Kami akan mengirimkan link untuk mengatur ulang password.</p>
                            </div>
                        </div>

                        @if (session('status'))
                            <div class="forgot-password-status">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="forgot-password-form">
                            @csrf

                            <label for="email" class="forgot-password-field">
                                <span>Email</span>
                                <div class="forgot-password-field__control">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M3 7l9 6 9-6"></path>
                                    </svg>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="nama@email.com"
                                    >
                                </div>
                                @error('email')
                                    <small class="forgot-password-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <div class="forgot-password-actions">
                                <button type="submit" class="forgot-password-button">Kirim Link Reset Password</button>
                            </div>
                        </form>

                        <div class="forgot-password-links">
                            <a href="{{ route('login') }}" class="forgot-password-link">Kembali ke login</a>
                        </div>
                    </div>

                    <p class="login-footer forgot-password-footer">&copy; {{ date('Y') }} Diskominfo Pagar Alam</p>
                </section>
            </section>
        </main>
    </body>
</html>
