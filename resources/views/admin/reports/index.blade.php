@extends('layouts.admin')

@section('title', 'Management Laporan - KLISE')
@section('page_title', 'Management Laporan')
@section('page_subtitle', 'Kelola laporan media dalam tampilan tabel yang ringkas.')
@section('hide_pagehead', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}?v={{ filemtime(public_path('css/admin/reports.css')) }}">
@endpush

@push('scripts')
    @include('layouts.partials.confirm-modal')
@endpush

@section('content')
    @php
        $sortUrl = function (string $column) use ($sort, $direction): string {
            $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

            return request()->fullUrlWithQuery([
                'sort' => $column,
                'direction' => $nextDirection,
                'page' => 1,
            ]);
        };

        $sortIcon = function (string $column) use ($sort, $direction): string {
            if ($sort !== $column) {
                return 'bi-arrow-down-up';
            }

            return $direction === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill';
        };
    @endphp

    <section class="reports-page-heading">
        <h1>Daftar Laporan</h1>

        <button type="button" class="table-toolbar-button table-toolbar-button--primary reports-download-button" data-reports-download-open>
            Download Laporan
        </button>
    </section>

    <section class="reports-table-card">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="admin-table-toolbar admin-table-toolbar--filters">
            <div class="admin-table-toolbar__side admin-table-toolbar__side--actions reports-toolbar-controls">
                <label class="admin-search-field">
                    <span class="admin-search-field__icon" aria-hidden="true">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="admin-table-search admin-table-search--with-icon"
                        placeholder="Cari laporan..."
                    >
                </label>

                <select name="media_type" class="admin-table-filter">
                    <option value="">Semua jenis media</option>
                    @foreach ($mediaTypes as $mediaType)
                        <option value="{{ $mediaType }}" @selected($selectedMediaType === $mediaType)>{{ $mediaType }}</option>
                    @endforeach
                </select>
                <button type="submit" class="table-toolbar-button">Filter</button>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table admin-table--reports">
                <thead>
                    <tr>
                        <th class="admin-table__th">No</th>
                        <th class="admin-table__th">Tanggal</th>
                        <th class="admin-table__th">
                            <a href="{{ $sortUrl('reporter_name') }}" class="admin-table__sort-link {{ $sort === 'reporter_name' ? 'is-active' : '' }}">
                                <span>Nama</span>
                                <span class="admin-table__sort-icon" aria-hidden="true">
                                    <i class="bi {{ $sortIcon('reporter_name') }}"></i>
                                </span>
                            </a>
                        </th>
                        <th class="admin-table__th">
                            <a href="{{ $sortUrl('media_name') }}" class="admin-table__sort-link {{ $sort === 'media_name' ? 'is-active' : '' }}">
                                <span>Media</span>
                                <span class="admin-table__sort-icon" aria-hidden="true">
                                    <i class="bi {{ $sortIcon('media_name') }}"></i>
                                </span>
                            </a>
                        </th>
                        <th class="admin-table__th">
                            <a href="{{ $sortUrl('headline') }}" class="admin-table__sort-link {{ $sort === 'headline' ? 'is-active' : '' }}">
                                <span>Judul Berita</span>
                                <span class="admin-table__sort-icon" aria-hidden="true">
                                    <i class="bi {{ $sortIcon('headline') }}"></i>
                                </span>
                            </a>
                        </th>
                        <th class="admin-table__th">
                            <a href="{{ $sortUrl('publish_date') }}" class="admin-table__sort-link {{ $sort === 'publish_date' ? 'is-active' : '' }}">
                                <span>Tanggal Tayang</span>
                                <span class="admin-table__sort-icon" aria-hidden="true">
                                    <i class="bi {{ $sortIcon('publish_date') }}"></i>
                                </span>
                            </a>
                        </th>
                        <th class="admin-table__th">
                            <a href="{{ $sortUrl('media_type') }}" class="admin-table__sort-link {{ $sort === 'media_type' ? 'is-active' : '' }}">
                                <span>Jenis Media</span>
                                <span class="admin-table__sort-icon" aria-hidden="true">
                                    <i class="bi {{ $sortIcon('media_type') }}"></i>
                                </span>
                            </a>
                        </th>
                        <th class="admin-table__th">Link Berita</th>
                        <th class="admin-table__th">Status</th>
                        <th class="admin-table__th">Kontrol</th>
                        <th class="admin-table__th admin-table__th--actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td class="admin-table__td">{{ $reports->firstItem() + $loop->index }}</td>
                            <td class="admin-table__td">
                                {{ $report->created_at ? $report->created_at->locale('id')->translatedFormat('l j F Y') : '-' }}
                            </td>
                            <td class="admin-table__td"><span class="report-cell__text" title="{{ $report->reporter_name }}">{{ $report->reporter_name }}</span></td>
                            <td class="admin-table__td"><span class="report-cell__text" title="{{ $report->media_name }}">{{ $report->media_name }}</span></td>
                            <td class="admin-table__td"><span class="report-cell__text" title="{{ $report->headline }}">{{ $report->headline }}</span></td>
                            <td class="admin-table__td">{{ $report->publish_date?->format('d M Y') ?: '-' }}</td>
                            <td class="admin-table__td"><span class="report-cell__text" title="{{ $report->media_type }}">{{ $report->media_type }}</span></td>
                            <td class="admin-table__td">
                                @if ($report->article_url)
                                    <a
                                        href="{{ $report->article_url }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="report-cell__link"
                                        title="{{ $report->article_url }}"
                                    >
                                        {{ $report->article_url }}
                                    </a>
                                @else
                                    <span class="report-cell__empty">-</span>
                                @endif
                            </td>
                            <td class="admin-table__td">
                                <span class="report-status-badge {{ $report->is_published ? 'is-published' : 'is-draft' }}">
                                    {{ $report->publication_status_label }}
                                </span>
                            </td>
                            <td class="admin-table__td">
                                <form
                                    method="POST"
                                    action="{{ route('admin.reports.update-status', $report) }}"
                                    class="report-publish-form"
                                    data-confirm-form
                                    data-confirm-title="Ubah Status Publikasi"
                                    data-confirm-message="Laporan ini akan diubah menjadi {{ $report->is_published ? 'Draft' : 'Published' }}."
                                    data-confirm-button="Ya, ubah"
                                    data-confirm-variant="primary"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_published" value="{{ $report->is_published ? 0 : 1 }}">
                                    <button
                                        type="submit"
                                        class="report-publish-toggle {{ $report->is_published ? 'is-on' : 'is-off' }}"
                                        aria-label="Ubah status publikasi"
                                        title="{{ $report->is_published ? 'Ubah ke Draft' : 'Ubah ke Published' }}"
                                    >
                                        <span class="report-publish-toggle__track" aria-hidden="true">
                                            <span class="report-publish-toggle__thumb"></span>
                                        </span>
                                        <span class="report-publish-toggle__label">{{ $report->is_published ? 'ON' : 'OFF' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="admin-table__td admin-table__td--actions">
                                <div class="report-table__actions">
                                    <a
                                        href="{{ route('admin.reports.show', $report) }}"
                                        class="report-action-button report-action-button--view"
                                        aria-label="Lihat detail laporan"
                                        title="Lihat detail laporan"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reports.destroy', $report) }}"
                                        data-confirm-form
                                        data-confirm-title="Hapus Laporan"
                                        data-confirm-message="Laporan ini akan dihapus permanen dari sistem."
                                        data-confirm-button="Ya, hapus"
                                        data-confirm-variant="danger"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="report-action-button report-action-button--delete"
                                            aria-label="Hapus laporan"
                                            title="Hapus laporan"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="admin-table__empty">Belum ada laporan media.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-table-footer">
            <p class="admin-table-footer__meta">
                Showing {{ $reports->count() ? $reports->firstItem() : 0 }} to {{ $reports->count() ? $reports->lastItem() : 0 }} of {{ $reports->total() }} results
            </p>

            @if ($reports->hasPages())
                <div class="admin-table-footer__pager">
                    @if ($reports->onFirstPage())
                        <span class="admin-table-footer__link is-disabled">Previous</span>
                    @else
                        <a href="{{ $reports->previousPageUrl() }}" class="admin-table-footer__link">Previous</a>
                    @endif

                    <span class="admin-table-footer__current">Page {{ $reports->currentPage() }}</span>

                    @if ($reports->hasMorePages())
                        <a href="{{ $reports->nextPageUrl() }}" class="admin-table-footer__link">Next</a>
                    @else
                        <span class="admin-table-footer__link is-disabled">Next</span>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <div class="reports-download-modal" data-reports-download-modal hidden>
        <div class="reports-download-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="reports-download-title">
            <div class="reports-download-modal__body">
                <h2 id="reports-download-title">Pilih Bulan</h2>

                <form method="GET" action="{{ route('admin.reports.download-monthly') }}" class="reports-download-form">
                    <input type="month" name="month" value="{{ now()->format('Y-m') }}" required>

                    <div class="reports-download-form__actions">
                        <button type="button" class="table-toolbar-button reports-download-form__cancel" data-reports-download-close>Batal</button>
                        <button type="submit" class="table-toolbar-button table-toolbar-button--primary">Download</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const initReportsDownloadModal = () => {
                const modal = document.querySelector('[data-reports-download-modal]');

                if (!modal || modal.dataset.reportsDownloadBound === '1') {
                    return;
                }

                modal.dataset.reportsDownloadBound = '1';

                const openButton = document.querySelector('[data-reports-download-open]');
                const closeButtons = modal.querySelectorAll('[data-reports-download-close]');
                const firstField = modal.querySelector('input[name="month"]');

                const openModal = () => {
                    modal.hidden = false;
                    modal.classList.add('is-open');
                    document.body.classList.add('reports-download-modal-open');

                    window.setTimeout(() => {
                        firstField?.focus({ preventScroll: true });
                    }, 100);
                };

                const closeModal = () => {
                    modal.classList.remove('is-open');
                    document.body.classList.remove('reports-download-modal-open');

                    window.setTimeout(() => {
                        if (!modal.classList.contains('is-open')) {
                            modal.hidden = true;
                        }
                    }, 180);
                };

                openButton?.addEventListener('click', openModal);

                closeButtons.forEach((button) => {
                    button.addEventListener('click', closeModal);
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.hidden) {
                        closeModal();
                    }
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initReportsDownloadModal, { once: true });
            } else {
                initReportsDownloadModal();
            }
        })();
    </script>
@endpush
