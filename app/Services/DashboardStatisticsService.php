<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\ArticleClick;
use App\Models\MediaReport;
use App\Models\User;

class DashboardStatisticsService
{
    public function build(): array
    {
        $today = now();

        $stats = [
            'today_clicks' => ArticleClick::whereDate('created_at', $today)->count(),
            'month_clicks' => ArticleClick::whereYear('created_at', $today->year)
                ->whereMonth('created_at', $today->month)
                ->count(),
            'year_clicks' => ArticleClick::whereYear('created_at', $today->year)->count(),
            'total_reports' => MediaReport::count(),
            'total_media' => MediaReport::distinct('media_name')->count('media_name'),
            'total_clicks' => ArticleClick::count(),
            'total_wartawan' => User::where('role', UserRole::Wartawan->value)->count(),
            'reports_this_month' => MediaReport::whereYear('created_at', $today->year)
                ->whereMonth('created_at', $today->month)
                ->count(),
            'online_reports' => MediaReport::where('media_type', 'SIBER / ONLINE')->count(),
            'print_reports' => MediaReport::where('media_type', '!=', 'SIBER / ONLINE')->count(),
        ];

        $dailySeries = collect(range(6, 0))->map(function (int $daysAgo) use ($today): array {
            $date = $today->copy()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('d M'),
                'value' => ArticleClick::whereDate('created_at', $date)->count(),
            ];
        });

        $monthlySeries = collect(range(5, 0))->map(function (int $monthsAgo) use ($today): array {
            $date = $today->copy()->subMonths($monthsAgo);

            return [
                'label' => $date->translatedFormat('M Y'),
                'value' => ArticleClick::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        });

        $yearlySeries = collect(range(4, 0))->map(function (int $yearsAgo) use ($today): array {
            $date = $today->copy()->subYears($yearsAgo);

            return [
                'label' => (string) $date->year,
                'value' => ArticleClick::whereYear('created_at', $date->year)->count(),
            ];
        });

        return [
            'stats' => $stats,
            'dailySeries' => $dailySeries,
            'monthlySeries' => $monthlySeries,
            'yearlySeries' => $yearlySeries,
        ];
    }
}
