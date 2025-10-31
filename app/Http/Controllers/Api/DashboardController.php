<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Medicine, Batch, Category, SaleItem, Sale, Purchase, Drug};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Cards: total medicines, stock value, expiring soon, out of stock
    public function cards()
    {
        $totalMedicines = Medicine::count();

        $stockValue = Drug::sum('selling_price');


        $expiringSoonBatches = Drug::whereBetween('expiry_date', [now(), now()->addDays(30)])->count();

        $outOfStock = Drug::where('stock_quantity', '<=', 100)->count();

        return response()->json([
            'total_medicines' => $totalMedicines,
            'stock_value'     => round($stockValue, 2),
            'expiring_soon'   => $expiringSoonBatches,
            'out_of_stock'    => $outOfStock,
        ]);
    }

    // Bar: Stock overview (top 10 by on-hand)
    public function stockOverview()
    {
        $rows = Drug::orderByDesc('stock_quantity')->take(5)->get();
        return response()->json([
            'labels' => $rows->pluck('drug_name'),
            'data'   => $rows->pluck('stock_quantity'),
        ]);
    }

    // Pie: Category distribution by on-hand quantity
    public function categoryDistribution()
    {
        $rows = Drug::select('category', DB::raw('SUM(stock_quantity) as total_stock'))
            ->groupBy('category')
            ->orderByDesc('total_stock')->take(5)->get();


        return response()->json([
            'labels' => $rows->pluck('category'),
            'data'   => $rows->pluck('total_stock'),
        ]);
    }

    // Line: Sales overview (last 7 days revenue)
    public function salesOverview()
    {
        $from = now()->subDays(6)->startOfDay();
        $to   = now()->endOfDay();
        $rows = SaleItem::join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sold_at', [$from, $to])
            ->groupBy(DB::raw('DATE(sales.sold_at)'))
            ->orderBy(DB::raw('DATE(sales.sold_at)'))
            ->selectRaw("DATE(sales.sold_at) as day, SUM(sale_items.quantity * sale_items.unit_price) as total")
            ->get();

        $days = collect(range(0, 6))->map(fn($i) => now()->subDays(6 - $i)->toDateString());
        $series = $days->map(fn($d) => (float) ($rows->firstWhere('day', $d)->total ?? 0));

        return response()->json([
            'labels' => $days->map(fn($d) => Carbon::parse($d)->format('D')),
            'data'   => $series,
        ]);
    }

    // Line: Purchases overview (last 4 weeks totals)
    public function purchasesOverview()
    {
        $from = now()->subWeeks(3)->startOfWeek();
        $rows = Purchase::where('status', '!=', 'pending')
            ->where('purchased_at', '>=', $from)
            ->groupBy(DB::raw("YEARWEEK(purchased_at, 3)")) // ISO week
            ->orderBy(DB::raw("YEARWEEK(purchased_at, 3)"))
            ->selectRaw("YEARWEEK(purchased_at,3) as wk, SUM(total) as total")
            ->get();

        // Build 4 labels: Week 1..4 (relative)
        $labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        $totals = [];
        for ($i = 3; $i >= 0; $i--) {
            $weekKey = now()->subWeeks($i)->format('oW'); // ISO year+week
            $totals[] = (float) ($rows->firstWhere('wk', now()->subWeeks($i)->format('oW'))->total ?? 0);
        }
        return response()->json(['labels' => $labels, 'data' => $totals]);
    }

    // Table: top selling products (last 30 days by quantity)
    public function topProducts()
    {
        $since = now()->subDays(30);
        $rows = SaleItem::join('medicines', 'medicines.id', '=', 'sale_items.medicine_id')
            ->join('categories', 'categories.id', '=', 'medicines.category_id')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.sold_at', '>=', $since)
            ->groupBy('sale_items.medicine_id', 'medicines.name', 'categories.name')
            ->orderByDesc(DB::raw('SUM(sale_items.quantity)'))
            ->limit(10)
            ->get(['medicines.name as drug', 'categories.name as category', DB::raw('SUM(sale_items.quantity) as sold')]);

        return response()->json($rows);
    }

    // Notifications for the right panel
    public function notifications()
    {
        $low = 2;


        $oos = 4;
        $pendingDeliveries = 3;

        $backupOk = true; // placeholder; wire to your backup job timestamp if you add one

        return response()->json([
            'low_stock' => $low,
            'out_of_stock' => $oos,
            'pending_deliveries' => $pendingDeliveries,
            'backup_ok' => $backupOk
        ]);
    }
}
