@extends('layouts.admin')

@section('title', 'Detail Laporan - KLISE')
@section('page_title', 'Detail Laporan')
@section('page_subtitle', 'Lihat detail laporan media yang dikirim wartawan.')
@section('hide_pagehead', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}?v={{ filemtime(public_path('css/admin/reports.css')) }}">
@endpush

@section('content')
    <section class="reports-page-heading">
        <h1>Detail Laporan</h1>
    </section>

    <section class="panel-card report-detail-panel">
        <div class="report-detail-panel__section">
            <span class="report-detail-panel__label">Identitas</span>

            <div class="report-detail-lines">
                <div class="report-detail-line">
                    <strong>Nama</strong>
                    <span>:</span>
                    <p>{{ $report->reporter_name }}</p>
                </div>

                <div class="report-detail-line">
                    <strong>Media</strong>
                    <span>:</span>
                    <p>{{ $report->media_name }}</p>
                </div>

                <div class="report-detail-line">
                    <strong>Jenis Media</strong>
                    <span>:</span>
                    <p>{{ $report->media_type }}</p>
                </div>

                <div class="report-detail-line">
                    <strong>Judul Berita</strong>
                    <span>:</span>
                    <p>{{ $report->headline }}</p>
                </div>

                <div class="report-detail-line">
                    <strong>Tanggal Tayang</strong>
                    <span>:</span>
                    <p>{{ $report->publish_date?->translatedFormat('d F Y') ?: '-' }}</p>
                </div>

                <div class="report-detail-line">
                    <strong>Tanggal Lapor</strong>
                    <span>:</span>
                    <p>{{ $report->created_at?->translatedFormat('d F Y') ?: '-' }}</p>
                </div>

                <div class="report-detail-line report-detail-line--full">
                    <strong>Link Berita</strong>
                    <span>:</span>
                    <p>
                        @if ($report->article_url)
                            <a href="{{ $report->article_url }}" target="_blank" rel="noopener" class="report-detail-panel__link">
                                {{ $report->article_url }}
                            </a>
                        @else
                            Tidak ada link berita
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="report-detail-panel__section">
            <span class="report-detail-panel__label">Bukti Pendukung</span>

            @if ($proofFiles !== [])
                <div class="report-proof-buttons">
                    @foreach ($proofFiles as $proofFile)
                        <a href="{{ $proofFile['view_url'] }}" target="_blank" rel="noopener" class="report-proof-button">
                            Lihat Bukti {{ $loop->iteration }}
                        </a>
                    @endforeach
                </div>
            @else
                <p class="report-detail-panel__empty">Belum ada lampiran bukti yang tersedia.</p>
            @endif
        </div>
    </section>
@endsection
