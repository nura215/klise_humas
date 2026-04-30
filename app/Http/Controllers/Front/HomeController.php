<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\MediaReport;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $headlineReport = MediaReport::query()
            ->published()
            ->latest('publish_date')
            ->first();

        $latestReports = MediaReport::query()
            ->published()
            ->when($headlineReport, fn ($query) => $query->whereKeyNot($headlineReport->getKey()))
            ->latest('publish_date')
            ->take(7)
            ->get();

        $latestSidebarReports = MediaReport::query()
            ->published()
            ->when($headlineReport, fn ($query) => $query->whereKeyNot($headlineReport->getKey()))
            ->latest('publish_date')
            ->take(4)
            ->get();

        $trendingReports = MediaReport::query()
            ->published()
            ->when($headlineReport, fn ($query) => $query->whereKeyNot($headlineReport->getKey()))
            ->orderByDesc('views_count')
            ->orderByDesc('publish_date')
            ->take(4)
            ->get();

        $onlineReports = MediaReport::query()
            ->published()
            ->where('media_type', 'SIBER / ONLINE')
            ->latest('publish_date')
            ->take(3)
            ->get();

        $printReports = MediaReport::query()
            ->published()
            ->where('media_type', '!=', 'SIBER / ONLINE')
            ->latest('publish_date')
            ->take(3)
            ->get();

        $categoryCounts = [
            'online' => MediaReport::query()->published()->where('media_type', 'SIBER / ONLINE')->count(),
            'cetak' => MediaReport::query()->published()->where('media_type', '!=', 'SIBER / ONLINE')->count(),
        ];

        return view('front.beranda', [
            'headlineReport' => $headlineReport,
            'latestReports' => $latestReports,
            'latestSidebarReports' => $latestSidebarReports,
            'trendingReports' => $trendingReports,
            'onlineReports' => $onlineReports,
            'printReports' => $printReports,
            'categoryCounts' => $categoryCounts,
        ]);
    }

    public function contact(): View
    {
        return view('front.kontak');
    }
}
