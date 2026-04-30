<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardStatisticsService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(DashboardStatisticsService $statistics): View
    {
        $dashboardStats = $statistics->build();

        return view('admin.dashboard', [
            ...$dashboardStats,
        ]);
    }
}
