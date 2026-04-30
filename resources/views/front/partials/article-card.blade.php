<article class="article-card">
    <a
        href="{{ $report->front_destination_url }}"
        class="article-card__image"
        @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
    >
        @include('front.partials.report-card-media', [
            'report' => $report,
            'imageClass' => 'article-card__media',
        ])
        <span class="article-card__badge">{{ $report->media_type }}</span>
    </a>

    <div class="article-card__content">
        <div class="article-card__meta">
            <span>{{ $report->media_name }}</span>
            <span>{{ $report->publish_date?->format('d M Y') }}</span>
        </div>

        <h3>
            <a
                href="{{ $report->front_destination_url }}"
                @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
            >{{ $report->display_title }}</a>
        </h3>
        <p>{{ $report->display_description }}</p>

        <div class="article-card__footer">
            <span>{{ number_format($report->views_count) }} klik</span>
            <span>{{ $report->reporter_name }}</span>
        </div>

        <div class="article-card__actions">
            <a
                href="{{ $report->front_destination_url }}"
                class="button-primary"
                @if ($report->front_opens_in_new_tab) target="_blank" rel="noopener" @endif
            >Buka Artikel</a>
            <button
                type="button"
                class="button-share"
                data-share-button
                data-share-url="{{ route('articles.show', $report) }}"
                data-share-title="{{ $report->display_title }}"
            >
                Bagikan
            </button>
        </div>
    </div>
</article>
