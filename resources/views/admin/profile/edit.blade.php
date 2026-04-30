@extends('layouts.admin')

@section('title', 'Profile Admin - KLISE')
@section('page_title', 'Profile Admin')
@section('page_subtitle', 'Kelola informasi akun administrator dan perbarui password dengan tampilan yang sama seperti dashboard admin.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/profile.css') }}?v={{ filemtime(public_path('css/admin/profile.css')) }}">
@endpush

@section('content')
    <section class="profile-grid">
        <article class="panel-card profile-card">
            <div class="section-headline section-headline--panel">
                <div>
                    <span class="eyebrow">Informasi Akun</span>
                    <h2>Perbarui data admin</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
                @csrf
                @method('patch')

                <div class="profile-form-grid">
                    <label class="profile-field">
                        <span>Nama Lengkap</span>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            autocomplete="name"
                            required
                        >
                        @error('name')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="profile-field">
                        <span>Email</span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            autocomplete="username"
                            required
                        >
                        @error('email')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="profile-field profile-field--readonly">
                        <span>Role</span>
                        <input type="text" value="{{ $user->role?->label() }}" readonly>
                    </label>
                </div>

                <div class="profile-actions">
                    <button type="submit" class="button-primary">Simpan Perubahan</button>

                    @if (session('status') === 'profile-updated')
                        <p class="profile-status">Perubahan profil berhasil disimpan.</p>
                    @endif
                </div>
            </form>
        </article>

        <article class="panel-card profile-card" id="update-password">
            <div class="section-headline section-headline--panel">
                <div>
                    <span class="eyebrow">Keamanan</span>
                    <h2>Ganti password admin</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="profile-form">
                @csrf
                @method('put')

                <div class="profile-form-grid profile-form-grid--single">
                    <label class="profile-field">
                        <span>Password Saat Ini</span>
                        <input
                            id="update_password_current_password"
                            name="current_password"
                            type="password"
                            autocomplete="current-password"
                            required
                        >
                        @if ($errors->updatePassword->has('current_password'))
                            <small class="profile-error">{{ $errors->updatePassword->first('current_password') }}</small>
                        @endif
                    </label>

                    <label class="profile-field">
                        <span>Password Baru</span>
                        <input
                            id="update_password_password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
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
                    <button type="submit" class="button-primary">Perbarui Password</button>

                    @if (session('status') === 'password-updated')
                        <p class="profile-status">Password berhasil diperbarui.</p>
                    @endif
                </div>
            </form>
        </article>
    </section>
@endsection
