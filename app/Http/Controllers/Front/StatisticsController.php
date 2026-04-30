<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\DashboardStatisticsService;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function index(DashboardStatisticsService $statistics): View
    {
        $dashboardStats = $statistics->build();

        return view('front.statistik', [
            ...$dashboardStats,
        ]);
    }
}
