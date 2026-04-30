<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Login</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">

        @vite(['resources/js/app.js'])
    </head>
    <body class="login-page">
        <main class="login-shell">
            <section class="login-stage">
                <aside class="login-visual" aria-hidden="true">
                    <div class="login-visual__content">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-visual__hero"
                        >
                    </div>
                </aside>

                <section class="login-panel">
                    <div class="login-mobile-visual" aria-hidden="true">
                        <img
                            src="{{ asset('images/icon_LogoLogin.png') }}"
                            alt="Ilustrasi portal {{ config('app.name', 'KLISE') }}"
                            class="login-mobile-visual__hero"
                        >
                    </div>

                    <div class="login-card">
                        <div class="login-card__header">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Logo {{ config('app.name', 'KLISE') }}"
                                class="login-card__logo"
                            >
                            <h1>Masuk ke akun Anda</h1>
                        </div>

                        @if (session('status'))
                            <div class="login-status">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="login-form">
                            @csrf

                            <div class="form-group">
                                <label for="email">Email</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </span>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="nama@email.com"
                                    >
                                </div>
                                @error('email')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <div class="field-control" x-data="{ showPassword: false }">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                        </svg>
                                    </span>
                                    <input
                                        id="password"
                                        name="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                    >
                                    <button
                                        type="button"
                                        class="field-action"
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
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-row">
                                <label for="remember_me" class="remember-option">
                                    <input id="remember_me" name="remember" type="checkbox">
                                    <span>Ingat saya</span>
                                </label>
                            </div>

                            <button type="submit" class="login-button">Masuk</button>

                            @if (Route::has('password.request'))
                                <div class="login-help">
                                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                                </div>
                            @endif
                        </form>
                    </div>

                    <p class="login-footer">&copy; {{ date('Y') }} Diskominfo Pagar Alam</p>
                </section>
            </section>
        </main>
    </body>
</html>
