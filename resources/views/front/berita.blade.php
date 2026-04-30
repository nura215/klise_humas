@extends('layouts.public')

@section('title', 'Semua Berita - KLISE')
@section('body_class', 'news-directory-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/articles.css') }}?v={{ filemtime(public_path('css/front/articles.css')) }}">
@endpush

@section('content')
    @php
        $selectedDateFrom = request('date_from', $defaultDateFrom);
        $selectedDateTo = request('date_to', $defaultDateTo);
        $hasActiveFilters = request('media_type') !== null && request('media_type') !== ''
            || trim((string) request('q')) !== ''
            || (request('date_from') !== null && request('date_from') !== $defaultDateFrom)
            || (request('date_to') !== null && request('date_to') !== $defaultDateTo);
    @endphp

    <section class="section-block news-directory-section">
        <div class="public-container news-directory-shell">
            <header class="news-directory-panel">
                <div class="news-directory-panel__copy">
                    <h1>Semua Berita</h1>
                    <p>Temukan informasi terbaru dan terkini BESEMAH.</p>
                </div>

                <form method="GET" action="{{ route('articles.index') }}" class="news-filter-bar">
                    <div class="news-filter-field news-filter-field--select">
                        <select name="media_type" aria-label="Filter kategori berita">
                            <option value="">Semua Kategori</option>
                            @foreach ($mediaTypes as $mediaType)
                                <option value="{{ $mediaType }}" @selected(request('media_type') === $mediaType)>{{ $mediaType }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="news-filter-field news-filter-field--dates">
                        <div class="news-filter-field__dates">
                            <input type="date" name="date_from" value="{{ $selectedDateFrom }}" aria-label="Tanggal mulai">
                            <input type="date" name="date_to" value="{{ $selectedDateTo }}" aria-label="Tanggal akhir">
                        </div>
                    </div>

                    <div class="news-filter-field news-filter-field--search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita..." aria-label="Cari berita">
                        <button type="submit" class="news-filter-field__submit">Cari</button>
                    </div>

                    @if ($hasActiveFilters)
                        <a href="{{ route('articles.index') }}" class="news-filter-bar__reset">Reset Filter</a>
                    @endif
                </form>
            </header>

            <div class="news-directory-results">
                @forelse ($reports as $report)
                    @include('front.partials.berita-item', ['report' => $report])
                @empty
                    <div class="empty-state news-directory-empty">
                        <h3>Berita tidak ditemukan</h3>
                        <p>Coba ubah kata kunci, kategori, atau rentang tanggal yang Anda gunakan.</p>
                        <a href="{{ route('articles.index') }}" class="button-primary">Lihat Semua Berita</a>
                    </div>
                @endforelse
            </div>

            @if ($reports->hasPages())
                <div class="pager">
                    @if ($reports->previousPageUrl())
                        <a href="{{ $reports->previousPageUrl() }}" class="button-secondary">Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $reports->currentPage() }}</span>
                    @if ($reports->nextPageUrl())
                        <a href="{{ $reports->nextPageUrl() }}" class="button-primary">Berikutnya</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
