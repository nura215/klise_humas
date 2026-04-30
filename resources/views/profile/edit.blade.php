@extends('layouts.wartawan')

@section('title', 'Profil Wartawan - KLISE')
@section('page_title', 'Ganti Password')
@section('page_subtitle', 'Perbarui password akun wartawan Anda.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wartawan/profile.css') }}?v={{ filemtime(public_path('css/wartawan/profile.css')) }}">
@endpush

@section('content')
    <section class="profile-grid">
        <article class="report-card profile-card profile-card--password" id="update-password">
            <div class="section-headline section-headline--panel profile-card__headline">
                <div>
                    <h2>Ganti password akun</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="profile-form">
                @csrf
                @method('put')

                <div class="profile-form-grid profile-form-grid--single">
                    <label class="profile-field">
                        <span>Password Baru</span>
                        <input
                            id="update_password_password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                            autofocus
                        >
                        @if ($errors->updatePassword->has('password'))
                            <small class="profile-error">{{ $errors->updatePassword->first('password') }}</small>
                        @endif
                    </label>

                    <label class="profile-field">
                        <span>Konfirmasi Password Baru</span>
                        <input
                            id="update_password_password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                        >
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <small class="profile-error">{{ $errors->updatePassword->first('password_confirmation') }}</small>
                        @endif
                    </label>
                </div>

                <div class="profile-actions">
                    <a href="{{ route('wartawan.dashboard') }}" class="button-secondary">Kembali</a>
                    <button type="submit" class="button-primary">Perbarui Password</button>

                    @if (session('status') === 'password-updated')
                        <p class="profile-status">Password berhasil diperbarui.</p>
                    @endif
                </div>
            </form>
        </article>
    </section>
@endsection
