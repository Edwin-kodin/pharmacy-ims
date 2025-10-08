<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    /** Pie: numbers of SKUs by status (in stock / low / out). */
    public function stockLevel(?int $categoryId = null): array
    {
        $rows = DB::table('medicines')
            ->leftJoin('batches', 'batches.medicine_id', '=', 'medicines.id')
            ->when($categoryId, fn($q) => $q->where('medicines.category_id', $categoryId))
            ->groupBy('medicines.id', 'medicines.reorder_level')
            ->selectRaw('medicines.id, medicines.reorder_level, COALESCE(SUM(batches.quantity),0) as on_hand')
            ->get();

        $in = $low = $out = 0;
        foreach ($rows as $r) {
            $on = (int)$r->on_hand;
            $rl = (int)$r->reorder_level;
            if ($on <= 0)      $out++;
            elseif ($on <= $rl) $low++;
            else               $in++;
        }
        return ['in_stock' => $in, 'low_stock' => $low, 'out_of_stock' => $out];
    }

    /** Bar: inventory valuation (WAC/FIFO/LIFO). */
    public function valuation(?int $categoryId = null): array
    {
        // Current remaining layers -> all three methods sum the same layers.
        $base = DB::table('batches')
            ->join('medicines', 'medicines.id', '=', 'batches.medicine_id')
            ->when($categoryId, fn($q) => $q->where('medicines.category_id', $categoryId));

        $value = (float)($base->selectRaw('SUM(batches.quantity * batches.cost_price) as v')->value('v') ?? 0);

        // Return three keys for the chart; values will often be equal for remaining stock.
        return [
            'fifo'  => round($value, 2),
            'lifo'  => round($value, 2),
            'wac'   => round($value, 2),
            'total_qty' => (int) (DB::table('batches')->sum('quantity') ?? 0),
        ];
    }

    /** Line: monthly sales totals (GHS) for a given year (default current). */
    public function monthlySales(int $year = null): array
    {
        $y = $year ?: now()->year;

        $rows = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereYear('sales.sold_at', $y)
            ->groupBy(DB::raw('MONTH(sales.sold_at)'))
            ->orderBy(DB::raw('MONTH(sales.sold_at)'))
            ->selectRaw('MONTH(sales.sold_at) as m, SUM(sale_items.quantity * sale_items.unit_price) as total')
            ->get()
            ->keyBy('m');

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = (float) ($rows[$i]->total ?? 0);
        }
        return compact('labels', 'data', 'y');
    }

    /** List: near expiry (<=30 days) and expired (< today). */
    public function expiryList(int $windowDays = 30, ?int $categoryId = null): array
    {
        $today = Carbon::today();
        $soonTo = $today->copy()->addDays($windowDays);

        $expired = DB::table('batches')
            ->join('medicines', 'medicines.id', '=', 'batches.medicine_id')
            ->leftJoin('categories', 'categories.id', '=', 'medicines.category_id')
            ->when($categoryId, fn($q) => $q->where('medicines.category_id', $categoryId))
            ->whereDate('batches.expiry_date', '<', $today)
            ->orderBy('batches.expiry_date')
            ->select([
                'medicines.name as drug',
                'categories.name as category',
                'batches.batch_no',
                'batches.expiry_date',
                'batches.quantity',
            ])->limit(20)->get();

        $soon = DB::table('batches')
            ->join('medicines', 'medicines.id', '=', 'batches.medicine_id')
            ->leftJoin('categories', 'categories.id', '=', 'medicines.category_id')
            ->when($categoryId, fn($q) => $q->where('medicines.category_id', $categoryId))
            ->whereBetween('batches.expiry_date', [$today, $soonTo])
            ->orderBy('batches.expiry_date')
            ->select([
                'medicines.name as drug',
                'categories.name as category',
                'batches.batch_no',
                'batches.expiry_date',
                'batches.quantity',
            ])->limit(20)->get();

        return ['expired' => $expired, 'soon' => $soon, 'window_days' => $windowDays];
    }

    /** Doughnut: damaged vs lost (last 90 days). */
    public function damages(int $days = 90): array
    {
        if (!DB::getSchemaBuilder()->hasTable('stock_adjustments')) {
            return ['damaged' => 0, 'lost' => 0, 'since_days' => $days];
        }

        $since = now()->subDays($days);
        $rows = DB::table('stock_adjustments')
            ->where('adjusted_at', '>=', $since)
            ->whereIn('type', ['damaged', 'lost'])
            ->groupBy('type')
            ->selectRaw('type, SUM(quantity) as qty')->pluck('qty', 'type');

        return [
            'damaged' => (int)($rows['damaged'] ?? 0),
            'lost'    => (int)($rows['lost'] ?? 0),
            'since_days' => $days
        ];
    }

    /** Supplier performance: on-time % (received_at <= expected_at). */
    public function supplierPerformance(int $limit = 5): array
    {
        if (
            !DB::getSchemaBuilder()->hasColumn('purchases', 'expected_at') ||
            !DB::getSchemaBuilder()->hasColumn('purchases', 'received_at')
        ) {
            return ['labels' => [], 'on_time' => []];
        }

        $rows = DB::table('purchases')
            ->join('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->whereNotNull('purchases.received_at')
            ->groupBy('suppliers.id', 'suppliers.name')
            ->selectRaw("
                suppliers.name,
                COUNT(*) as deliveries,
                SUM(CASE WHEN received_at <= expected_at THEN 1 ELSE 0 END) as on_time
            ")
            ->orderByDesc('deliveries')
            ->limit($limit)
            ->get();

        $labels = $rows->pluck('name')->all();
        $onTimePercent = $rows->map(
            fn($r) =>
            $r->deliveries ? round(($r->on_time / $r->deliveries) * 100, 1) : 0
        )->all();

        return ['labels' => $labels, 'on_time' => $onTimePercent];
    }
}
