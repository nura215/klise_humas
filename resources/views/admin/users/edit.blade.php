@extends('layouts.admin')

@section('title', 'Edit User - KLISE')
@section('page_title', 'Edit User')
@section('page_subtitle', 'Perbarui data user secara manual.')
@section('hide_pagehead', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}?v={{ filemtime(public_path('css/admin/users.css')) }}">
@endpush

@section('content')
    <div class="user-page-heading">
        <h1>Edit User</h1>
        <p>Perbarui data user secara manual.</p>
    </div>

    <section class="panel-card panel-card--narrow">
        <div class="section-headline section-headline--panel">
            <div>
                <span class="eyebrow">Edit Data</span>
                <h2>Perbarui user {{ $user->name }}.</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="user-page-form">
            @csrf
            @method('PUT')

            <div class="user-page-form__grid user-page-form__grid--single">
                <div class="user-page-form__group">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="user-page-form__group">
                    <label for="media_name">Nama Media / Unit</label>
                    <input id="media_name" type="text" name="media_name" value="{{ old('media_name', $user->media_name) }}">
                </div>

                <div class="user-page-form__group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="user-page-form__actions user-page-form__actions--submit-end">
                <button type="submit" class="button-primary">Update User</button>
            </div>
        </form>
    </section>
@endsection
