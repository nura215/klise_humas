<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Front\ArticleController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\StatisticsController;
use App\Http\Controllers\Wartawan\ReportController as WartawanReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact.index');
Route::get('/statistik', [StatisticsController::class, 'index'])->name('statistics.index');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{report}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/artikel/{report}/kunjungi', [ArticleController::class, 'visit'])->name('articles.visit');
Route::get('/artikel/{report}/bukti', [ArticleController::class, 'proof'])->name('articles.proof');
Route::get('/artikel/{report}/bukti/file', [ArticleController::class, 'proofFile'])->name('articles.proof-file');
Route::get('/artikel/{report}/bukti/download', [ArticleController::class, 'proofDownload'])->name('articles.proof-download');

Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route(request()->user()->dashboardRouteName());
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'password.changed', 'role:wartawan'])->prefix('wartawan')->name('wartawan.')->group(function () {
    Route::get('/dashboard', [WartawanReportController::class, 'index'])->name('dashboard');
    Route::post('/laporan', [WartawanReportController::class, 'store'])->name('reports.store');
});

Route::middleware(['auth', 'password.changed', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::get('/users/upload-excel', [UserManagementController::class, 'uploadExcel'])->name('users.upload-excel');
    Route::post('/users/import-excel', [UserManagementController::class, 'importExcel'])->name('users.import-excel');
    Route::get('/users/template-excel', [UserManagementController::class, 'downloadTemplate'])->name('users.template-excel');
    Route::get('/users/download-accounts', [UserManagementController::class, 'downloadAccounts'])->name('users.download-accounts');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}/password', [UserManagementController::class, 'updatePassword'])->name('users.update-password');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::get('/laporan', [ReportManagementController::class, 'index'])->name('reports.index');
    Route::get('/laporan/download/bulanan', [ReportManagementController::class, 'downloadMonthly'])->name('reports.download-monthly');
    Route::patch('/laporan/{report}/status', [ReportManagementController::class, 'updateStatus'])->name('reports.update-status');
    Route::get('/laporan/{report}', [ReportManagementController::class, 'show'])->name('reports.show');
    Route::delete('/laporan/{report}', [ReportManagementController::class, 'destroy'])->name('reports.destroy');
});

require __DIR__.'/auth.php';
