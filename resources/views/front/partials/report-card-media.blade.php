@php
    $imageClass = $imageClass ?? '';
    $frameClass = $frameClass ?? trim($imageClass.' card-preview-frame');
    $alt = $alt ?? $report->display_title;
    $fallbackImage = $fallbackImage ?? asset('images/baground_login.png');
    $loading = $loading ?? 'lazy';
    $isPdfCardPreview = $report->card_preview_type === 'pdf';
@endphp

@if ($isPdfCardPreview)
    <iframe
        src="{{ $report->card_preview_url }}"
        title="Preview PDF {{ $alt }}"
        class="{{ $frameClass }}"
        @if ($loading) loading="{{ $loading }}" @endif
        tabindex="-1"
        aria-hidden="true"
        scrolling="no"
    ></iframe>
@else
    <img
        src="{{ $report->card_preview_url }}"
        alt="{{ $alt }}"
        class="{{ $imageClass }}"
        @if ($loading) loading="{{ $loading }}" @endif
        onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
    >
@endif
