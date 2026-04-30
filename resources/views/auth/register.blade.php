<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'KLISE') }} - Daftar Wartawan</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}?v={{ filemtime(public_path('css/auth/register.css')) }}">
    </head>
    <body class="register-page">
        <main class="register-shell">
            <section class="register-stage">
                <aside class="register-visual" aria-hidden="true">
                    <img src="{{ asset('images/icon_LogoLogin.png') }}" alt="Ilustrasi KLISE" class="register-visual__hero">
                </aside>

                <section class="register-panel">
                    <div class="register-card">
                        <div class="register-card__header">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo KLISE" class="register-card__logo">
                            <h1>Daftar Wartawan</h1>
                            <p>Buat akun wartawan untuk mengirim laporan media ke portal KLISE.</p>
                        </div>

                        @include('layouts.partials.flash')

                        <form method="POST" action="{{ route('register') }}" class="register-form">
                            @csrf

                            <div class="register-form__group">
                                <label for="name">Nama Wartawan</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                            </div>

                            <div class="register-form__group">
                                <label for="media_name">Nama Media</label>
                                <input id="media_name" type="text" name="media_name" value="{{ old('media_name') }}" required>
                            </div>

                            <div class="register-form__group">
                                <label for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                            </div>

                            <div class="register-form__group">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password" required autocomplete="new-password">
                            </div>

                            <div class="register-form__group">
                                <label for="password_confirmation">Konfirmasi Password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                            </div>

                            <div class="register-form__actions">
                                <a href="{{ route('login') }}" class="text-link">Sudah punya akun?</a>
                                <button type="submit" class="button-primary">Daftar Sekarang</button>
                            </div>
                        </form>
                    </div>
                </section>
            </section>
        </main>
    </body>
</html>
