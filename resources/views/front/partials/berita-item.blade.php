@php
    [$badgeLabel, $badgeClass] = match ($report->media_type) {
        'SIBER / ONLINE' => ['Siber / Online', 'is-online'],
        'CETAK HARIAN' => ['Cetak Harian', 'is-daily'],
        'CETAK MINGGUAN' => ['Cetak Mingguan', 'is-weekly'],
        default => ['Cetak Bulanan', 'is-monthly'],
    };

    $fallbackImage = asset('images/baground_login.png');
    $destinationUrl = $report->front_destination_url;
    $shareUrl = route('articles.show', $report);
    $hasPdfPreview = $report->card_preview_type === 'pdf';
@endphp

<article class="news-list-item">
    <a
        href="{{ $destinationUrl }}"
        class="news-list-item__link-overlay"
        @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
        aria-label="Buka berita {{ $report->display_title }}"
    ></a>

    <div class="news-list-item__image-wrap {{ $hasPdfPreview ? 'is-pdf' : '' }}">
        @include('front.partials.report-card-media', [
            'report' => $report,
            'imageClass' => 'news-list-item__image',
            'frameClass' => 'news-list-item__pdf',
            'fallbackImage' => $fallbackImage,
        ])
    </div>

    <div class="news-list-item__content">
        <div class="news-list-item__meta-top">
            <span class="news-category-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
        </div>

        <h2>
            <span>{{ $report->display_title }}</span>
        </h2>

        <p>{{ $report->display_description }}</p>

        <div class="news-list-item__meta-bottom">
            <div class="news-list-item__meta-stats">
                <span>
                    <i class="bi bi-calendar4-week"></i>
                    {{ $report->publish_date?->format('d M Y') ?: '-' }}
                </span>
                <span>
                    <i class="bi bi-eye"></i>
                    {{ number_format($report->views_count) }}
                </span>
            </div>
            <button
                type="button"
                class="button-share news-list-item__share"
                data-share-button
                data-share-url="{{ $shareUrl }}"
                data-share-title="{{ $report->display_title }}"
                data-share-copied-label="Link Tersalin"
            >
                <i class="bi bi-share"></i>
                <span>Share</span>
            </button>
        </div>
    </div>
</article>
