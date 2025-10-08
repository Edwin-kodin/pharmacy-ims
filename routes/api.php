<?php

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
    $now = Carbon::now();
    $oneMonthFromNow = Carbon::now()->addMonth();

    Route::get('cards', fn() => response()->json([
        'total_medicines' => Medicine::count(),
        'stock_value'     => Medicine::sum('selling_price'),
        'expiring_soon'   => Medicine::whereBetween('expiry_date', [$now, $oneMonthFromNow])->count(),
        'out_of_stock'    => Medicine::where('stock_quantity', '<', 10)->count(),
    ]));

    $stockOverview = Medicine::select('drug_name', DB::raw('SUM(stock_quantity) as total_stock_quantity'))
        ->groupBy('drug_name')
        ->orderByDesc('total_stock_quantity')
        ->limit(5)
        ->get();
    $labels = $stockOverview->pluck('drug_name')->toArray();
    $data = $stockOverview->pluck('total_stock_quantity')->toArray();
    Route::get('stock-overview', fn() => response()->json([

        'labels' => $labels,
        'data'   => $data,
    ]));

    Route::get('category-distribution', fn() => response()->json([
        'labels' => ['Pain Relief', 'Antibiotics', 'Vitamins', 'Diabetes'],
        'data'   => [40, 25, 20, 15],
    ]));

    Route::get('sales-overview', fn() => response()->json([
        'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        'data'   => [1200, 1500, 900, 1700, 2000, 1800, 2200],
    ]));

    Route::get('purchases-overview', fn() => response()->json([
        'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        'data'   => [5000, 7000, 6000, 8000],
    ]));

    Route::get('top-products', fn() => response()->json([
        ['drug' => 'Paracetamol', 'category' => 'Pain Relief', 'sold' => 500],
        ['drug' => 'Vitamin C', 'category' => 'Supplement', 'sold' => 300],
        ['drug' => 'Ibuprofen', 'category' => 'Anti-inflammatory', 'sold' => 250],
    ]));

    Route::get('notifications', fn() => response()->json([
        'low_stock' => 5,
        'out_of_stock' => 2,
        'pending_deliveries' => 1,
        'backup_ok' => true
    ]));
});
