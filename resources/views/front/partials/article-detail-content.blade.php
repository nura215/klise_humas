@php
    $relatedReports = $relatedReports ?? collect();
    $latestSidebarReports = $latestSidebarReports ?? collect();
    $trendingReports = $trendingReports ?? collect();
    $isOnline = $report->media_type === 'SIBER / ONLINE';
    $categoryLabel = $isOnline ? 'Online' : 'Cetak';
    $categoryClass = $isOnline ? 'is-online' : 'is-cetak';
    $publishLabel = $report->publish_date?->translatedFormat('d F Y') ?: '-';
@endphp

<section class="news-shell article-detail-shell">
    <div class="public-container news-shell__grid article-detail-shell__grid">
        <div class="news-shell__main article-detail-shell__main">
            <div class="news-tabs article-detail-tabs">
                <a href="{{ route('beranda') }}" class="news-tabs__item">Beranda</a>
                <a href="{{ route('articles.index') }}" class="news-tabs__item">Semua Berita</a>
                <span class="news-tabs__item is-active">Detail</span>
            </div>

            <article class="lead-story article-feature">
                <div class="lead-story__image-wrap article-feature__image-wrap">
                    @include('front.partials.report-card-media', [
                        'report' => $report,
                        'imageClass' => 'lead-story__image',
                        'loading' => null,
                    ])
                </div>

                <div class="lead-story__content article-feature__content">
                    <div class="lead-story__body article-feature__body">
                        <div class="article-feature__eyebrow">
                            <span class="story-tag {{ $categoryClass }}">{{ $categoryLabel }}</span>
                            <span class="article-feature__publisher">{{ $report->media_name }}</span>
                        </div>

                        <h1 class="article-feature__title">{{ $report->display_title }}</h1>
                        <p class="article-feature__summary">{{ $report->display_description }}</p>
                    </div>

                    <div class="lead-story__footer article-feature__footer">
                        <div class="lead-story__meta-bar article-feature__meta-bar">
                            <span>
                                <i class="bi bi-calendar3"></i>
                                {{ $publishLabel }}
                            </span>
                            <span>
                                <i class="bi bi-eye"></i>
                                {{ number_format($report->views_count) }}
                            </span>
                            @if ($report->proof_url)
                                <span>
                                    <i class="bi bi-file-earmark-text"></i>
                                    Bukti terbit tersedia
                                </span>
                            @endif
                        </div>

                        <div class="article-feature__actions">
                            @if ($report->proof_url)
                                <a href="{{ $report->proof_url }}" class="button-secondary">Lihat Bukti</a>
                            @endif

                            <button
                                type="button"
                                class="button-share lead-story__share"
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
                </div>
            </article>

            <section class="news-section article-detail-section">
                <div class="news-section__head">
                    <div>
                        <span class="eyebrow">Artikel Lainnya</span>
                    </div>
                    <a href="{{ route('articles.index') }}" class="text-link">Kembali ke daftar</a>
                </div>

                @if ($relatedReports->isNotEmpty())
                    <div class="story-grid article-detail-related-grid">
                        @foreach ($relatedReports as $relatedReport)
                            @php
                                $relatedIsOnline = $relatedReport->media_type === 'SIBER / ONLINE';
                            @endphp

                            <article class="story-card">
                                <a href="{{ route('articles.show', $relatedReport) }}" class="story-card__image-wrap">
                                    @include('front.partials.report-card-media', [
                                        'report' => $relatedReport,
                                        'imageClass' => 'story-card__image',
                                    ])
                                </a>

                                <div class="story-card__content">
                                    <div class="story-card__meta">
                                        <span class="story-tag {{ $relatedIsOnline ? 'is-online' : 'is-cetak' }}">
                                            {{ $relatedIsOnline ? 'Online' : 'Cetak' }}
                                        </span>
                                    </div>

                                    <h3>
                                        <a href="{{ route('articles.show', $relatedReport) }}">{{ $relatedReport->display_title }}</a>
                                    </h3>

                                    <div class="story-card__footer">
                                        <div class="story-card__meta-bar">
                                            <span>{{ $relatedReport->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                            <span><i class="bi bi-eye"></i> {{ number_format($relatedReport->views_count) }}</span>
                                        </div>

                                        <button
                                            type="button"
                                            class="button-share story-card__share"
                                            data-share-button
                                            data-share-url="{{ route('articles.show', $relatedReport) }}"
                                            data-share-title="{{ $relatedReport->display_title }}"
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
                @else
                    <div class="empty-state article-detail-empty">
                        <h3>Belum ada artikel terkait</h3>
                        <p>Artikel lain akan tampil di sini setelah laporan baru dipublikasikan.</p>
                    </div>
                @endif
            </section>
        </div>

        <aside class="news-sidebar article-detail-sidebar">
            <section class="sidebar-card sidebar-card--trending">
                <h2>Trending</h2>

                <div class="trending-list">
                    @forelse ($trendingReports as $trendingReport)
                        <article class="trending-story">
                            <a href="{{ route('articles.show', $trendingReport) }}" class="trending-story__image-wrap">
                                @include('front.partials.report-card-media', [
                                    'report' => $trendingReport,
                                    'imageClass' => 'trending-story__image',
                                ])
                            </a>

                            <div class="trending-story__content">
                                <span class="trending-story__date">{{ $trendingReport->publish_date?->translatedFormat('d F Y') ?: '-' }}</span>
                                <h3><a href="{{ route('articles.show', $trendingReport) }}">{{ $trendingReport->display_title }}</a></h3>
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
                    @forelse ($latestSidebarReports as $latestReport)
                        @php
                            $latestIsOnline = $latestReport->media_type === 'SIBER / ONLINE';
                        @endphp

                        <article class="sidebar-story">
                            <a href="{{ route('articles.show', $latestReport) }}" class="sidebar-story__image-wrap">
                                @include('front.partials.report-card-media', [
                                    'report' => $latestReport,
                                    'imageClass' => 'sidebar-story__image',
                                ])
                            </a>

                            <div class="sidebar-story__content">
                                <div class="sidebar-story__meta">
                                    <span>{{ $latestReport->publish_date?->translatedFormat('d M Y') ?: '-' }}</span>
                                    <span>{{ $latestIsOnline ? 'Online' : 'Cetak' }}</span>
                                </div>
                                <h3><a href="{{ route('articles.show', $latestReport) }}">{{ $latestReport->display_title }}</a></h3>
                            </div>
                        </article>
                    @empty
                        <p class="category-column__empty">Belum ada berita terbaru.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
</section>
