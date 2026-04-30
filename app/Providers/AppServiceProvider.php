<?php

namespace App\Providers;

use App\Models\MediaReport;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.public', function ($view): void {
            $footerPopularReports = MediaReport::query()
                ->published()
                ->orderByDesc('views_count')
                ->orderByDesc('publish_date')
                ->take(3)
                ->get();

            $view->with('footerPopularReports', $footerPopularReports);
        });
    }
}
