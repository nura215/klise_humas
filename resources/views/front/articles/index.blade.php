@extends('layouts.public')

@section('title', 'Artikel Media - KLISE')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/articles.css') }}?v={{ filemtime(public_path('css/front/articles.css')) }}">
@endpush

@section('content')
    <section class="page-hero">
        <div class="public-container page-hero__inner">
            <div>
                <span class="eyebrow">Daftar Artikel</span>
                <h1>Publikasi media yang sudah tayang.</h1>
                <p>Cari berdasarkan judul, media, atau filter jenis media untuk menemukan artikel yang relevan.</p>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="public-container">
            <form method="GET" action="{{ route('articles.index') }}" class="filter-panel">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, media, atau wartawan">
                <select name="media_type">
                    <option value="">Semua jenis media</option>
                    @foreach ($mediaTypes as $mediaType)
                        <option value="{{ $mediaType }}" @selected(request('media_type') === $mediaType)>{{ $mediaType }}</option>
                    @endforeach
                </select>
                <button type="submit" class="button-primary">Terapkan Filter</button>
            </form>

            <div class="article-grid article-grid--listing">
                @forelse ($reports as $report)
                    @include('front.partials.article-card', ['report' => $report])
                @empty
                    <div class="empty-state">
                        <h3>Artikel tidak ditemukan</h3>
                        <p>Coba ubah kata kunci atau filter media yang Anda gunakan.</p>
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
