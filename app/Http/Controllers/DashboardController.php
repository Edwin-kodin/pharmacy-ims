<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Medicine, Batch, Category, SaleItem, Sale, Purchase};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Cards: total medicines, stock value, expiring soon, out of stock
    public function cards()
    {
        $totalMedicines = Medicine::count();

        $stockValue = Batch::select(DB::raw('SUM(quantity * cost_price) as v'))->value('v') ?? 0;

        $expiringSoonBatches = Batch::whereBetween('expiry_date', [now(), now()->addDays(30)])->count();

        $outOfStock = Medicine::withSum('batches as on_hand', 'quantity')
            ->having('on_hand', '<=', 0)->count();

        return response()->json([
            'total_medicines' => $totalMedicines,
            'stock_value'     => round($stockValue, 2),
            'expiring_soon'   => (int) $expiringSoonBatches,
            'out_of_stock'    => (int) $outOfStock,
        ]);
    }

    // Bar: Stock overview (top 10 by on-hand)
    public function stockOverview()
    {
        $rows = Medicine::withSum('batches as on_hand', 'quantity')
            ->orderByDesc('on_hand')->limit(10)->get(['id', 'name']);
        return response()->json([
            'labels' => $rows->pluck('name'),
            'data'   => $rows->pluck('on_hand')->map(fn($v) => (int)$v),
        ]);
    }

    // Pie: Category distribution by on-hand quantity
    public function categoryDistribution()
    {
        $rows = Category::query()
            ->leftJoin('medicines', 'medicines.category_id', '=', 'categories.id')
            ->leftJoin('batches', 'batches.medicine_id', '=', 'medicines.id')
            ->groupBy('categories.id', 'categories.name')
            ->select('categories.name', DB::raw('COALESCE(SUM(batches.quantity),0) as qty'))
            ->get();

        $total = max(1, $rows->sum('qty'));
        return response()->json([
            'labels' => $rows->pluck('name'),
            'data'   => $rows->pluck('qty')->map(fn($q) => round(($q / $total) * 100, 2)), // percentages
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
        $low = Medicine::withSum('batches as on_hand', 'quantity')
            ->havingRaw('on_hand <= reorder_level')->count();

        $oos = Medicine::withSum('batches as on_hand', 'quantity')
            ->having('on_hand', '<=', 0)->count();

        $pendingDeliveries = Purchase::whereIn('status', ['pending', 'partial'])->count();

        $backupOk = true; // placeholder; wire to your backup job timestamp if you add one

        return response()->json([
            'low_stock' => $low,
            'out_of_stock' => $oos,
            'pending_deliveries' => $pendingDeliveries,
            'backup_ok' => $backupOk
        ]);
    }
}
