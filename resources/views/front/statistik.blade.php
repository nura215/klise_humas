@extends('layouts.public')

@section('title', 'Statistik - KLISE')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/statistics.css') }}?v={{ filemtime(public_path('css/front/statistics.css')) }}">
@endpush

@section('content')
    @php
        $trafficItems = [
            [
                'label' => 'Hari Ini',
                'value' => $stats['today_clicks'],
                'class' => 'is-red',
            ],
            [
                'label' => 'Bulan Ini',
                'value' => $stats['month_clicks'],
                'class' => 'is-orange',
            ],
            [
                'label' => 'Tahun Ini',
                'value' => $stats['year_clicks'],
                'class' => 'is-teal',
            ],
        ];

        $chartPayload = [
            'activity' => [
                'labels' => collect($trafficItems)->pluck('label')->all(),
                'values' => collect($trafficItems)->pluck('value')->all(),
            ],
            'daily' => [
                'labels' => $dailySeries->pluck('label')->all(),
                'values' => $dailySeries->pluck('value')->all(),
            ],
            'monthly' => [
                'labels' => $monthlySeries->pluck('label')->all(),
                'values' => $monthlySeries->pluck('value')->all(),
            ],
            'yearly' => [
                'labels' => $yearlySeries->pluck('label')->all(),
                'values' => $yearlySeries->pluck('value')->all(),
            ],
        ];
    @endphp

    <section class="statistics-page">
        <div class="public-container statistics-page-shell" data-front-statistics>
            <header class="statistics-overview-card">
                <div class="statistics-overview-card__copy">
                    <h1>Dashboard statistik<br>Jumlah pengunjung KLISE</h1>
                </div>

                <div class="statistics-overview-card__ring">
                    <div class="statistics-overview-card__chart">
                        <canvas data-stats-chart="activity-overview" aria-label="Ringkasan total pengunjung"></canvas>
                    </div>

                    <div class="statistics-overview-card__badge">
                        <span>Total Pengunjung</span>
                        <strong>{{ number_format($stats['total_clicks']) }}</strong>
                    </div>
                </div>
            </header>

            <section class="statistics-section">
                <div class="statistics-grid">
                    <article class="statistics-card statistics-card--traffic">
                        <div class="statistics-card__head statistics-card__head--traffic">
                            <div>
                                <h3>Trafic Pengunjung</h3>
                            </div>
                        </div>

                        <div class="statistics-traffic">
                            <div class="statistics-traffic__chart">
                                <canvas data-stats-chart="activity-share" aria-label="Distribusi traffic pengunjung"></canvas>
                            </div>

                            <div class="statistics-traffic__legend">
                                @foreach ($trafficItems as $item)
                                    <div class="statistics-traffic__legend-item">
                                        <span class="statistics-dot {{ $item['class'] }}"></span>
                                        <span>{{ $item['label'] }}</span>
                                        <strong>{{ number_format($item['value']) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </article>

                    <article class="statistics-card statistics-card--daily">
                        <div class="statistics-card__head">
                            <div>
                                <span class="statistics-card__label">Harian</span>
                                <h3>Pengunjung 7 hari terakhir</h3>
                            </div>
                            <span class="statistics-card__icon" aria-hidden="true">
                                <i class="bi bi-activity"></i>
                            </span>
                        </div>

                        <div class="statistics-card__chart statistics-card__chart--daily">
                            <canvas data-stats-chart="daily-trend" aria-label="Grafik pengunjung 7 hari terakhir"></canvas>
                        </div>
                    </article>

                    <article class="statistics-card statistics-card--monthly">
                        <div class="statistics-card__head">
                            <div>
                                <span class="statistics-card__label">Bulanan</span>
                                <h3>Pengunjung 6 bulan terakhir</h3>
                            </div>
                            <span class="statistics-card__icon" aria-hidden="true">
                                <i class="bi bi-bar-chart-line-fill"></i>
                            </span>
                        </div>

                        <div class="statistics-card__chart statistics-card__chart--monthly">
                            <canvas data-stats-chart="monthly-volume" aria-label="Grafik pengunjung 6 bulan terakhir"></canvas>
                        </div>
                    </article>

                    <article class="statistics-card statistics-card--yearly">
                        <div class="statistics-card__head">
                            <div>
                                <span class="statistics-card__label">Tahunan</span>
                                <h3>Pengunjung 5 tahun terakhir</h3>
                            </div>
                            <span class="statistics-card__icon" aria-hidden="true">
                                <i class="bi bi-calendar-range-fill"></i>
                            </span>
                        </div>

                        <div class="statistics-card__chart statistics-card__chart--yearly">
                            <canvas data-stats-chart="yearly-performance" aria-label="Grafik pengunjung 5 tahun terakhir"></canvas>
                        </div>
                    </article>
                </div>
            </section>

            <script type="application/json" data-front-statistics-payload>@json($chartPayload)</script>
        </div>
    </section>
@endsection

@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
    @endpush
@endonce
