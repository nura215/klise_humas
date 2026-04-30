@extends('layouts.public')

@section('title', 'KLISE - Portal Laporan Media')

@section('content')
    @php
        $categoryLabel = fn ($report) => $report->media_type === 'SIBER / ONLINE' ? 'Online' : 'Cetak';
        $categoryClass = fn ($report) => $report->media_type === 'SIBER / ONLINE' ? 'is-online' : 'is-cetak';
    @endphp

    <section class="news-hero" id="beranda">
        <div class="public-container">
            @if ($headlineReport)
                <article class="spotlight-card">
                    @include('front.partials.report-card-media', [
                        'report' => $headlineReport,
                        'imageClass' => 'spotlight-card__image',
                        'loading' => null,
                    ])
                    <div class="spotlight-card__overlay"></div>

                    <div class="spotlight-card__content">
                        <span class="spotlight-card__label">Breaking News</span>
                        <h1>{{ $headlineReport->display_title }}</h1>
                        <p>{{ $headlineReport->display_description }}</p>

                        <div class="spotlight-card__meta">
                            <span>
                                <i class="bi bi-calendar3"></i>
                                {{ $headlineReport->publish_date?->translatedFormat('d M Y') ?: '-' }}
                            </span>
                            <span>
                                <i class="bi bi-bookmark"></i>
                                {{ $categoryLabel($headlineReport) }}
                            </span>
                        </div>

                        <div class="spotlight-card__actions">
                            <a
                                href="{{ $headlineReport->front_destination_url }}"
                                class="spotlight-card__button"
                                @if ($headlineReport->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                            >Selengkapnya</a>
                        </div>
                    </div>
                </article>
            @else
                <div class="empty-state">
                    <h3>Belum ada artikel tayang</h3>
                    <p>Laporan media yang sudah terbit akan tampil di halaman depan.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="news-shell">
        <div class="public-container news-shell__grid">
            <div class="news-shell__main">
                <div class="news-tabs">
                    <span class="news-tabs__item is-active">Terbaru</span>
                    <span class="news-tabs__item news-tabs__item--secondary">
                        <i class="bi bi-send-fill" aria-hidden="true"></i>
                        Populer
                    </span>
                </div>

                @if ($latestReports->isNotEmpty())
                    @php($leadReport = $latestReports->first())

                    <article class="lead-story">
                        <a
                            href="{{ $leadReport->front_destination_url }}"
                            class="lead-story__image-wrap"
                            @if ($leadReport->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                        >
                            @include('front.partials.report-card-media', [
                                'report' => $leadReport,
                                'imageClass' => 'lead-story__image',
                            ])
                        </a>

                        <div class="lead-story__content">
                            <div class="lead-story__body">
                                <span class="story-tag {{ $categoryClass($leadReport) }}">{{ $categoryLabel($leadReport) }}</span>
                                <h2>
                                    <a
                                        href="{{ $leadReport->front_destination_url }}"
                                        @if ($leadReport->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                    >{{ $leadReport->display_title }}</a>
                                </h2>
                                <p>{{ $leadReport->lead_description }}</p>
                            </div>

                            <div class="lead-story__footer">
                                <div class="lead-story__meta-bar">
                                    <span class="lead-story__date">{{ $leadReport->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                    <span><i class="bi bi-eye"></i> {{ number_format($leadReport->views_count) }}</span>
                                </div>

                                <button
                                    type="button"
                                    class="button-share lead-story__share"
                                    data-share-button
                                    data-share-url="{{ route('articles.show', $leadReport) }}"
                                    data-share-title="{{ $leadReport->display_title }}"
                                    data-share-copied-label="Link Tersalin"
                                >
                                    <i class="bi bi-share"></i>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </article>

                    <div class="story-grid home-story-grid">
                        @foreach ($latestReports->slice(1) as $report)
                            <article class="story-card">
                                <a
                                    href="{{ $report->front_destination_url }}"
                                    class="story-card__image-wrap"
                                    @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                >
                                    @include('front.partials.report-card-media', [
                                        'report' => $report,
                                        'imageClass' => 'story-card__image',
                                    ])
                                </a>

                                <div class="story-card__content">
                                    <div class="story-card__meta">
                                        <span class="story-tag {{ $categoryClass($report) }}">{{ $categoryLabel($report) }}</span>
                                    </div>
                                    <h3>
                                        <a
                                            href="{{ $report->front_destination_url }}"
                                            @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                        >{{ $report->display_title }}</a>
                                    </h3>

                                    <div class="story-card__footer">
                                        <div class="story-card__meta-bar">
                                            <span>{{ $report->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                            <span><i class="bi bi-eye"></i> {{ number_format($report->views_count) }}</span>
                                        </div>

                                        <button
                                            type="button"
                                            class="button-share story-card__share"
                                            data-share-button
                                            data-share-url="{{ route('articles.show', $report) }}"
                                            data-share-title="{{ $report->display_title }}"
                                            data-share-copied-label="Link Tersalin"
                                        >
                                            <i class="bi bi-share"></i>
                                            <span>Share</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="home-news-cta">
                    <a href="{{ route('articles.index') }}" class="home-news-cta__button">
                        <span>Lihat Semua Berita</span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>

                <section class="news-section">
                    <div class="news-section__head">
                        <div>
                            <h2>Kategori Online & Cetak</h2>
                        </div>
                    </div>

                    <div class="category-columns">
                        <div class="category-column">
                            <div class="category-column__head">
                                <span class="story-tag is-online">Online</span>
                                <strong>{{ number_format($categoryCounts['online']) }}</strong>
                            </div>

                            <div class="category-column__list">
                                @forelse ($onlineReports as $report)
                                    <article class="category-story">
                                        <a
                                            href="{{ $report->front_destination_url }}"
                                            class="category-story__image-wrap"
                                            @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                        >
                                            @include('front.partials.report-card-media', [
                                                'report' => $report,
                                                'imageClass' => 'category-story__image',
                                            ])
                                        </a>
                                        <div class="category-story__content">
                                            <span>{{ $report->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                            <h3>
                                                <a
                                                    href="{{ $report->front_destination_url }}"
                                                    @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                                >{{ $report->display_title }}</a>
                                            </h3>
                                        </div>
                                    </article>
                                @empty
                                    <p class="category-column__empty">Belum ada berita online.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="category-column">
                            <div class="category-column__head">
                                <span class="story-tag is-cetak">Cetak</span>
                                <strong>{{ number_format($categoryCounts['cetak']) }}</strong>
                            </div>

                            <div class="category-column__list">
                                @forelse ($printReports as $report)
                                    <article class="category-story">
                                        <a
                                            href="{{ $report->front_destination_url }}"
                                            class="category-story__image-wrap"
                                            @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                        >
                                            @include('front.partials.report-card-media', [
                                                'report' => $report,
                                                'imageClass' => 'category-story__image',
                                            ])
                                        </a>
                                        <div class="category-story__content">
                                            <span>{{ $report->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                            <h3>
                                                <a
                                                    href="{{ $report->front_destination_url }}"
                                                    @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                                >{{ $report->display_title }}</a>
                                            </h3>
                                        </div>
                                    </article>
                                @empty
                                    <p class="category-column__empty">Belum ada berita cetak.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="news-sidebar">
                <section class="sidebar-card sidebar-card--trending">
                    <h2>Trending</h2>

                    <div class="trending-list">
                        @forelse ($trendingReports as $report)
                            <article class="trending-story">
                                <a
                                    href="{{ $report->front_destination_url }}"
                                    class="trending-story__image-wrap"
                                    @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                >
                                    @include('front.partials.report-card-media', [
                                        'report' => $report,
                                        'imageClass' => 'trending-story__image',
                                    ])
                                </a>

                                <div class="trending-story__content">
                                    <span class="trending-story__date">{{ $report->publish_date?->translatedFormat('d F Y') ?: '-' }}</span>
                                    <h3>
                                        <a
                                            href="{{ $report->front_destination_url }}"
                                            @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                        >{{ $report->display_title }}</a>
                                    </h3>
                                </div>
                            </article>
                        @empty
                            <p class="category-column__empty">Belum ada berita trending.</p>
                        @endforelse
                    </div>
                </section>

                <section class="sidebar-card">
                    <h2>Berita Terbaru</h2>

                    <div class="sidebar-story-list">
                        @forelse ($latestSidebarReports as $report)
                            <article class="sidebar-story">
                                <a
                                    href="{{ $report->front_destination_url }}"
                                    class="sidebar-story__image-wrap"
                                    @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                >
                                    @include('front.partials.report-card-media', [
                                        'report' => $report,
                                        'imageClass' => 'sidebar-story__image',
                                    ])
                                </a>

                                <div class="sidebar-story__content">
                                    <div class="sidebar-story__meta">
                                        <span>{{ $report->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                        <span>{{ $categoryLabel($report) }}</span>
                                    </div>
                                    <h3>
                                        <a
                                            href="{{ $report->front_destination_url }}"
                                            @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
                                        >{{ $report->display_title }}</a>
                                    </h3>
                                </div>
                            </article>
                        @empty
                            <p class="category-column__empty">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </section>

                <section class="sidebar-card">
                    <h2>Kategori</h2>

                    <div class="category-counts">
                        <div class="category-counts__item">
                            <span class="category-counts__order">1</span>
                            <span class="category-counts__label">Online</span>
                            <strong>{{ number_format($categoryCounts['online']) }}</strong>
                        </div>
                        <div class="category-counts__item">
                            <span class="category-counts__order">2</span>
                            <span class="category-counts__label">Cetak</span>
                            <strong>{{ number_format($categoryCounts['cetak']) }}</strong>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </section>
@endsection
