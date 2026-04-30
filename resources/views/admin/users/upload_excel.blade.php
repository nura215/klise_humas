@extends('layouts.admin')

@section('title', 'Upload Excel User - KLISE')
@section('page_title', 'Upload Excel User')
@section('page_subtitle', 'Import akun wartawan sekaligus dengan password sementara otomatis.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}?v={{ filemtime(public_path('css/admin/users.css')) }}">
@endpush

@section('content')
    <section class="panel-card panel-card--narrow">
        <div class="section-headline section-headline--panel">
            <div>
                <span class="eyebrow">Bulk Import</span>
                <h2>Upload file Excel sesuai template.</h2>
            </div>
        </div>

        <div class="excel-guide">
            <p>Header yang didukung:</p>
            <ul>
                <li><code>name</code> atau <code>nama</code></li>
                <li><code>media_name</code> atau <code>nama_media</code></li>
                <li><code>email</code></li>
            </ul>
            <p>Semua data yang diimport akan dibuat sebagai user <strong>wartawan</strong>.</p>
            <p>Password sementara dibuat otomatis oleh sistem dan akan tampil di halaman <strong>Management User</strong>.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.import-excel') }}" enctype="multipart/form-data" class="excel-upload-form">
            @csrf
            <div class="user-page-form__group">
                <label for="excel_file">Pilih file Excel</label>
                <input id="excel_file" type="file" name="excel_file" accept=".xlsx,.xls,.csv" required>
            </div>

            <div class="user-page-form__actions user-page-form__actions--start">
                <button type="submit" class="button-primary">Import Sekarang</button>
                <a href="{{ route('admin.users.template-excel') }}" class="button-secondary">Download Template</a>
                <a href="{{ route('admin.users.create') }}" class="button-secondary">Input Manual</a>
            </div>
        </form>
    </section>
@endsection
