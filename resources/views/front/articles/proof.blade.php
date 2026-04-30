@extends('layouts.public')

@section('title', 'Bukti Terbit - '.$report->display_title.' - KLISE')
@section('body_class', 'proof-viewer-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/articles.css') }}?v={{ filemtime(public_path('css/front/articles.css')) }}">
@endpush

@section('content')
    <section class="section-block section-block--soft proof-viewer-section">
        <div class="public-container proof-viewer-shell {{ $isPdf ? 'proof-viewer-shell--pdf' : '' }}">
            <div class="proof-viewer-card">
                <header class="proof-viewer-heading">
                    <h1>{{ $report->headline }}</h1>
                </header>

                @if (count($proofFiles) > 1 || (! $isPdf && ! $isImage))
                    <div class="proof-viewer-toolbar">
                        @if (count($proofFiles) > 1)
                            <div class="proof-viewer-files" aria-label="Daftar lampiran bukti">
                                @foreach ($proofFiles as $index => $proofFile)
                                    <a
                                        href="{{ $proofFile['select_url'] }}"
                                        class="proof-viewer-file {{ $selectedProof['path'] === $proofFile['path'] ? 'is-active' : '' }}"
                                    >
                                        <span class="proof-viewer-file__label">Lampiran {{ $index + 1 }}</span>
                                        <span class="proof-viewer-file__name">{{ \Illuminate\Support\Str::limit($proofFile['name'], 32) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @if (! $isPdf && ! $isImage)
                            <div class="proof-viewer-toolbar__actions">
                                <a href="{{ $downloadUrl }}" class="button-secondary">
                                    <i class="bi bi-download" aria-hidden="true"></i>
                                    <span>Download</span>
                                </a>
                                <button type="button" class="button-primary" data-proof-print>
                                    <i class="bi bi-printer" aria-hidden="true"></i>
                                    <span>Cetak</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="proof-viewer-stage {{ $isPdf ? 'proof-viewer-stage--pdf' : '' }}" data-proof-stage>
                    @if ($isImage)
                        <div class="proof-viewer-stage__controls">
                            <div class="proof-viewer-stage__controls-title">
                                <i class="bi bi-file-earmark-image" aria-hidden="true"></i>
                                <span>{{ \Illuminate\Support\Str::limit($selectedProof['name'], 42) }}</span>
                            </div>

                            <div class="proof-viewer-stage__controls-actions">
                                <button type="button" class="proof-viewer-control-button" data-proof-zoom-out aria-label="Perkecil tampilan">
                                    <i class="bi bi-dash-lg" aria-hidden="true"></i>
                                </button>
                                <output class="proof-viewer-stage__zoom-value" data-proof-zoom-value>100%</output>
                                <button type="button" class="proof-viewer-control-button" data-proof-zoom-in aria-label="Perbesar tampilan">
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                </button>
                                <a href="{{ $downloadUrl }}" class="proof-viewer-control-button proof-viewer-control-button--label">
                                    <i class="bi bi-download" aria-hidden="true"></i>
                                    <span>Download</span>
                                </a>
                                <button type="button" class="proof-viewer-control-button proof-viewer-control-button--label" data-proof-print>
                                    <i class="bi bi-printer" aria-hidden="true"></i>
                                    <span>Cetak</span>
                                </button>
                            </div>
                        </div>

                        <div class="proof-viewer-stage__viewport" data-proof-viewport>
                            <div class="proof-viewer-stage__canvas" data-proof-canvas>
                                <img
                                    src="{{ $proofUrl }}"
                                    alt="Bukti terbit {{ $report->headline }}"
                                    class="proof-viewer-stage__image"
                                    data-proof-image
                                >
                            </div>
                        </div>
                    @elseif ($isPdf)
                        <iframe
                            src="{{ $proofUrl }}#toolbar=1&navpanes=0&scrollbar=1&view=FitH"
                            class="proof-viewer-stage__frame"
                            title="Preview bukti terbit {{ $report->headline }}"
                            data-proof-frame
                        ></iframe>
                    @else
                        <div class="proof-viewer-stage__fallback">
                            <i class="bi bi-file-earmark-text"></i>
                            <h2>Preview file belum didukung</h2>
                            <p>File ini tetap bisa diunduh dan dibuka dari perangkat Anda.</p>
                            <a href="{{ $downloadUrl }}" class="button-primary">Download File</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            document.querySelectorAll('[data-proof-print]').forEach((printButton) => {
                printButton.addEventListener('click', () => {
                    const pdfFrame = document.querySelector('[data-proof-frame]');

                    if (pdfFrame?.contentWindow) {
                        pdfFrame.contentWindow.focus();
                        pdfFrame.contentWindow.print();

                        return;
                    }

                    window.print();
                });
            });

            const proofImage = document.querySelector('[data-proof-image]');
            const viewport = document.querySelector('[data-proof-viewport]');
            const canvas = document.querySelector('[data-proof-canvas]');
            const zoomValue = document.querySelector('[data-proof-zoom-value]');
            const zoomOutButton = document.querySelector('[data-proof-zoom-out]');
            const zoomInButton = document.querySelector('[data-proof-zoom-in]');

            if (!(proofImage && viewport && canvas && zoomValue && zoomOutButton && zoomInButton)) {
                return;
            }

            const MIN_SCALE = 0.4;
            const MAX_SCALE = 4;
            const STEP = 0.1;
            let naturalWidth = 0;
            let naturalHeight = 0;
            let currentScale = 1;
            let fitScale = 1;

            const clamp = (value) => Math.min(MAX_SCALE, Math.max(MIN_SCALE, value));

            const updateZoomLabel = () => {
                zoomValue.textContent = `${Math.round(currentScale * 100)}%`;
            };

            const applyScale = (nextScale, { preserveCenter = true } = {}) => {
                if (!naturalWidth || !naturalHeight) {
                    return;
                }

                const previousWidth = naturalWidth * currentScale;
                const previousHeight = naturalHeight * currentScale;
                const centerX = viewport.scrollLeft + (viewport.clientWidth / 2);
                const centerY = viewport.scrollTop + (viewport.clientHeight / 2);

                currentScale = clamp(nextScale);
                canvas.style.width = `${naturalWidth * currentScale}px`;
                canvas.style.height = `${naturalHeight * currentScale}px`;
                updateZoomLabel();

                if (!preserveCenter) {
                    viewport.scrollLeft = Math.max(0, (canvas.offsetWidth - viewport.clientWidth) / 2);
                    viewport.scrollTop = 0;

                    return;
                }

                const ratioX = (naturalWidth * currentScale) / Math.max(previousWidth, 1);
                const ratioY = (naturalHeight * currentScale) / Math.max(previousHeight, 1);

                viewport.scrollLeft = Math.max(0, (centerX * ratioX) - (viewport.clientWidth / 2));
                viewport.scrollTop = Math.max(0, (centerY * ratioY) - (viewport.clientHeight / 2));
            };

            const computeFitScale = () => {
                const usableWidth = Math.max(viewport.clientWidth - 12, 120);

                return clamp(usableWidth / naturalWidth);
            };

            const fitToViewport = () => {
                fitScale = computeFitScale();
                applyScale(fitScale, { preserveCenter: false });
            };

            const handleImageReady = () => {
                naturalWidth = proofImage.naturalWidth;
                naturalHeight = proofImage.naturalHeight;
                fitToViewport();
            };

            if (proofImage.complete) {
                handleImageReady();
            } else {
                proofImage.addEventListener('load', handleImageReady, { once: true });
            }

            zoomOutButton.addEventListener('click', () => applyScale(currentScale - STEP));
            zoomInButton.addEventListener('click', () => applyScale(currentScale + STEP));

            viewport.addEventListener('wheel', (event) => {
                if (!event.ctrlKey) {
                    return;
                }

                event.preventDefault();
                applyScale(currentScale + (event.deltaY < 0 ? STEP : -STEP));
            }, { passive: false });

            window.addEventListener('resize', () => {
                if (!naturalWidth || !naturalHeight) {
                    return;
                }

                const shouldRefit = Math.abs(currentScale - fitScale) <= 0.06;
                const nextFitScale = computeFitScale();

                fitScale = nextFitScale;

                if (shouldRefit) {
                    applyScale(fitScale, { preserveCenter: false });
                }
            });
        })();
    </script>
@endpush
