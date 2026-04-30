@extends('layouts.admin')

@section('title', 'Tambah User - KLISE')
@section('page_title', 'Tambah User')
@section('page_subtitle', 'Tambah akun wartawan dengan password sementara yang dibuat otomatis oleh sistem.')
@section('hide_pagehead', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}?v={{ filemtime(public_path('css/admin/users.css')) }}">
@endpush

@section('content')
    <section class="user-page-heading">
        <h1>Tambah Data Wartawan</h1>
    </section>

    <section class="user-page-grid">
        <article class="panel-card">
            <div class="section-headline section-headline--panel">
                <div>
                    <span class="eyebrow">Input Manual</span>
                    <h2>Tambahkan satu user baru.</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="user-page-form">
                @csrf

                <div class="user-page-form__grid user-page-form__grid--single">
                    <div class="user-page-form__group">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="user-page-form__group">
                        <label for="media_name">Nama Media / Unit</label>
                        <input id="media_name" type="text" name="media_name" value="{{ old('media_name') }}">
                    </div>

                    <div class="user-page-form__group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="user-page-form__actions user-page-form__actions--single">
                    <button type="submit" class="button-primary">Simpan User</button>
                </div>
            </form>
        </article>

        <article class="panel-card">
            <div class="section-headline section-headline--panel">
                <div>
                    <span class="eyebrow">Import Excel</span>
                    <h2>Upload banyak user sekaligus.</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.import-excel') }}" enctype="multipart/form-data" class="excel-upload-form">
                @csrf
                <div class="excel-dropzone" data-file-dropzone>
                    <input
                        id="excel_file"
                        type="file"
                        name="excel_file"
                        accept=".xlsx,.xls,.csv"
                        class="excel-dropzone__input"
                        data-file-input
                        required
                    >
                    <label for="excel_file" class="excel-dropzone__label">
                        <span class="excel-dropzone__icon" aria-hidden="true">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                        </span>
                        <span class="excel-dropzone__title">Drag & drop file Excel di sini</span>
                        <span class="excel-dropzone__meta">Format .xlsx, .xls, .csv dengan ukuran maksimal 5 MB</span>
                        <span class="excel-dropzone__cta">Pilih File</span>
                        <span class="excel-dropzone__selected" data-file-name>
                            <span>Belum ada file dipilih</span>
                        </span>
                    </label>
                </div>

                <div class="user-page-form__actions user-page-form__actions--start">
                    <button type="submit" class="button-primary">Import Excel</button>
                    <a href="{{ route('admin.users.template-excel') }}" class="button-secondary">Download Template</a>
                </div>
            </form>
        </article>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-file-dropzone]').forEach((dropzone) => {
            const input = dropzone.querySelector('[data-file-input]');
            const fileName = dropzone.querySelector('[data-file-name]');
            const fileNameText = fileName?.querySelector('span');

            if (!input || !fileName || !fileNameText) {
                return;
            }

            const updateFileName = () => {
                const selectedFile = input.files?.[0];

                if (!selectedFile) {
                    fileNameText.textContent = 'Belum ada file dipilih';
                    dropzone.classList.remove('is-filled');

                    return;
                }

                fileNameText.textContent = selectedFile.name;
                dropzone.classList.add('is-filled');
            };

            input.addEventListener('change', updateFileName);

            ['dragenter', 'dragover'].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropzone.classList.add('is-dragover');
                });
            });

            ['dragleave', 'dragend', 'drop'].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    if (eventName !== 'drop') {
                        dropzone.classList.remove('is-dragover');
                    }
                });
            });

            dropzone.addEventListener('drop', (event) => {
                const droppedFiles = event.dataTransfer?.files;

                dropzone.classList.remove('is-dragover');

                if (!droppedFiles?.length) {
                    return;
                }

                input.files = droppedFiles;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    </script>
@endpush
