<?php

use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReportsController;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;



Route::prefix('reports')->group(function () {
    Route::get('cards',       [ReportsController::class, 'cards']);
    Route::get('inventory',   [ReportsController::class, 'inventory']);
    Route::get('trends',      [ReportsController::class, 'trends']);
    Route::get('categories',  [ReportsController::class, 'categories']);
});


Route::prefix('dashboard')->group(function () {
    Route::get('cards', [DashboardController::class, 'cards']);
    Route::get('stock-overview', [DashboardController::class, 'stockOverview']);

    Route::get('category-distribution', [DashboardController::class, 'categoryDistribution']);

    Route::get('sales-overview', [DashboardController::class, 'salesOverview']);

    Route::get('purchases-overview', [DashboardController::class, 'purchasesOverview']);

    Route::get('top-products', [DashboardController::class, 'topProducts']);

    Route::get('notifications', [DashboardController::class, 'notifications']);
});
