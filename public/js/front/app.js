document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            menu.classList.toggle('is-open');
            toggle.classList.toggle('is-open');
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menu.classList.remove('is-open');
                toggle.classList.remove('is-open');
            });
        });
    }

    document.querySelectorAll('[data-share-button]').forEach((button) => {
        const originalMarkup = button.innerHTML;
        const copiedLabel = button.dataset.shareCopiedLabel || 'Link Tersalin';

        button.addEventListener('click', async (event) => {
            event.preventDefault();
            event.stopPropagation();

            const url = button.dataset.shareUrl;
            const title = button.dataset.shareTitle || 'KLISE';

            if (!url) {
                return;
            }

            try {
                if (navigator.share) {
                    await navigator.share({ title, url });
                } else if (navigator.clipboard) {
                    await navigator.clipboard.writeText(url);
                    button.classList.add('is-copied');
                    button.textContent = copiedLabel;

                    window.setTimeout(() => {
                        button.innerHTML = originalMarkup;
                        button.classList.remove('is-copied');
                    }, 1800);
                } else {
                    window.prompt('Salin link artikel ini:', url);
                }
            } catch (error) {
                console.error(error);
            }
        });
    });

    initFrontStatistics();
});

function initFrontStatistics() {
    const root = document.querySelector('[data-front-statistics]');
    const payloadElement = document.querySelector('[data-front-statistics-payload]');

    if (!root || !payloadElement || typeof window.Chart === 'undefined') {
        return;
    }

    try {
        const payload = JSON.parse(payloadElement.textContent);
        const formatter = new Intl.NumberFormat('id-ID');

        window.Chart.defaults.font.family = 'Sora, sans-serif';
        window.Chart.defaults.color = '#6c7f9d';
        window.Chart.defaults.plugins.legend.display = false;
        window.Chart.defaults.animation.duration = 420;
        window.Chart.defaults.animation.easing = 'easeOutCubic';

        createStatsChart(
            root.querySelector('[data-stats-chart="activity-overview"]'),
            createActivityDoughnutConfig(payload.activity, formatter, {
                cutout: '76%',
                hoverOffset: 4,
                spacing: 1,
                tooltipEnabled: false,
            })
        );

        createStatsChart(
            root.querySelector('[data-stats-chart="activity-share"]'),
            createActivityDoughnutConfig(payload.activity, formatter, {
                cutout: '66%',
                hoverOffset: 6,
                spacing: 2,
                tooltipEnabled: true,
            })
        );

        createStatsChart(root.querySelector('[data-stats-chart="daily-trend"]'), {
            type: 'line',
            data: {
                labels: payload.daily.labels,
                datasets: [{
                    label: 'Klik',
                    data: payload.daily.values,
                    borderColor: '#2d6ef2',
                    backgroundColor: (context) => createStatsGradient(context, 'rgba(45, 110, 242, 0.26)', 'rgba(45, 110, 242, 0.02)'),
                    fill: true,
                    pointRadius: 3.5,
                    pointHoverRadius: 4.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2d6ef2',
                    pointBorderWidth: 2,
                    tension: 0.38,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: 'rgba(214, 226, 244, 0.78)',
                        },
                    },
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${formatter.format(context.raw)} klik`;
                            },
                        },
                    },
                },
            },
        });

        createStatsChart(root.querySelector('[data-stats-chart="monthly-volume"]'), {
            type: 'bar',
            data: {
                labels: payload.monthly.labels,
                datasets: [{
                    data: payload.monthly.values,
                    backgroundColor: '#2d6ef2',
                    borderRadius: 10,
                    borderSkipped: false,
                    maxBarThickness: 32,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: 'rgba(214, 226, 244, 0.78)',
                        },
                    },
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${formatter.format(context.raw)} klik`;
                            },
                        },
                    },
                },
            },
        });

        createStatsChart(root.querySelector('[data-stats-chart="yearly-performance"]'), {
            type: 'bar',
            data: {
                labels: payload.yearly.labels,
                datasets: [{
                    data: payload.yearly.values,
                    backgroundColor: '#ef4444',
                    borderRadius: 999,
                    borderSkipped: false,
                    barThickness: 14,
                }],
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: 'rgba(214, 226, 244, 0.78)',
                        },
                    },
                    y: {
                        ticks: {
                            autoSkip: false,
                        },
                        grid: {
                            display: false,
                        },
                    },
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${formatter.format(context.raw)} klik`;
                            },
                        },
                    },
                },
            },
        });
    } catch (error) {
        console.error(error);
    }
}

function createStatsChart(canvas, config) {
    if (!canvas) {
        return null;
    }

    return new window.Chart(canvas, config);
}

function createActivityDoughnutConfig(series, formatter, options = {}) {
    const {
        cutout = '68%',
        hoverOffset = 8,
        spacing = 2,
        tooltipEnabled = true,
    } = options;

    return {
        type: 'doughnut',
        data: {
            labels: series.labels,
            datasets: [{
                data: series.values,
                backgroundColor: ['#ef4444', '#f59e0b', '#14b8a6'],
                borderWidth: 0,
                hoverOffset,
                spacing,
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout,
            plugins: {
                tooltip: tooltipEnabled
                    ? {
                        callbacks: {
                            label(context) {
                                return `${context.label}: ${formatter.format(context.raw)} klik`;
                            },
                        },
                    }
                    : {
                        enabled: false,
                    },
            },
        },
    };
}

function createStatsGradient(context, startColor, endColor) {
    const chart = context.chart;
    const { ctx, chartArea } = chart;

    if (!chartArea) {
        return endColor;
    }

    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
    gradient.addColorStop(0, startColor);
    gradient.addColorStop(1, endColor);

    return gradient;
}
