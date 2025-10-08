<?php

namespace App\Services;

use App\Services\ReportService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    /** Build a base batches query with filters applied. */
    protected function baseBatches(array $f = [])
    {
        $q = DB::table('batches')
            ->join('medicines', 'medicines.id', '=', 'batches.medicine_id');

        if (!empty($f['category_id'])) {
            $q->where('medicines.category_id', $f['category_id']);
        }
        if (!empty($f['from'])) {
            $q->whereDate('batches.expiry_date', '>=', $f['from']);
        }
        if (!empty($f['to'])) {
            $q->whereDate('batches.expiry_date', '<=', $f['to']);
        }
        return $q;
    }

    /** Cards: total stock, low stock, expired items, stock value. */
    public function cards(array $f = []): array
    {
        $base = $this->baseBatches($f);

        $totalStock = (int) (clone $base)->sum('batches.quantity');

        $stockValue = (float) ((clone $base)
            ->selectRaw('SUM(batches.quantity * batches.cost_price) as v')
            ->value('v') ?? 0);

        $expiredItems = (int) ((clone $base)
            ->whereDate('batches.expiry_date', '<', Carbon::today())
            ->sum('batches.quantity')); // total units expired

        // Low stock = medicines where on_hand > 0 and <= reorder_level
        $lowStock = DB::table('medicines')
            ->leftJoin('batches', 'batches.medicine_id', '=', 'medicines.id')
            ->when(!empty($f['category_id']), fn($q) => $q->where('medicines.category_id', $f['category_id']))
            ->groupBy('medicines.id', 'medicines.reorder_level')
            ->selectRaw('medicines.id, medicines.reorder_level, COALESCE(SUM(batches.quantity),0) as on_hand')
            ->havingRaw('on_hand > 0 AND on_hand <= medicines.reorder_level')
            ->count();

        return [
            'total_stock'   => $totalStock,
            'low_stock'     => $lowStock,
            'expired_items' => $expiredItems,
            'stock_value'   => round($stockValue, 2),
        ];
    }

    /** Inventory table (one row per medicine). */
    public function inventory(array $f = [])
    {
        $rows = DB::table('medicines')
            ->leftJoin('categories', 'categories.id', '=', 'medicines.category_id')
            ->leftJoin('batches', 'batches.medicine_id', '=', 'medicines.id')
            ->when(!empty($f['category_id']), fn($q) => $q->where('medicines.category_id', $f['category_id']))
            ->when(!empty($f['from']), fn($q) => $q->whereDate('batches.expiry_date', '>=', $f['from']))
            ->when(!empty($f['to']), fn($q) => $q->whereDate('batches.expiry_date', '<=', $f['to']))
            ->groupBy('medicines.id', 'medicines.name', 'categories.name', 'medicines.reorder_level')
            ->select([
                'medicines.id',
                'medicines.name as drug',
                'categories.name as category',
                'medicines.reorder_level',
                DB::raw('COALESCE(SUM(batches.quantity),0) as stock'),
                // MIN() ignores NULL so only nonzero-qty batches are considered
                DB::raw('MIN(CASE WHEN batches.quantity > 0 THEN batches.expiry_date END) as expiry'),
            ])
            ->orderBy('medicines.name')
            ->get();

        $today = Carbon::today()->toDateString();

        // Map to add status string
        return $rows->map(function ($r) use ($today) {
            $status = 'In Stock';
            $stock = (int) $r->stock;
            $expiry = $r->expiry ? Carbon::parse($r->expiry)->toDateString() : null;

            if ($stock <= 0) {
                $status = $expiry && $expiry < $today ? 'Expired' : 'Out of Stock';
            } elseif ($expiry && $expiry < $today) {
                $status = 'Expired';
            } elseif ($stock <= (int)$r->reorder_level) {
                $status = 'Low Stock';
            }

            return [
                'drug'     => $r->drug,
                'category' => $r->category ?? '—',
                'stock'    => $stock,
                'expiry'   => $expiry ?? '—',
                'status'   => $status,
            ];
        });
    }

    /** Trends dataset: labels + stock + near_expiry (<= 30 days). */
    public function trends(array $f = [], int $limit = 10): array
    {
        // On-hand
        $onhand = $this->baseBatches($f)
            ->select('medicines.id', 'medicines.name', DB::raw('SUM(batches.quantity) as stock'))
            ->groupBy('medicines.id', 'medicines.name')
            ->orderByDesc('stock')
            ->limit($limit)
            ->get();

        $ids = $onhand->pluck('id')->all();

        // Near expiry (next 30 days) only for those ids
        $near = $this->baseBatches($f)
            ->whereBetween('batches.expiry_date', [Carbon::today(), Carbon::today()->copy()->addDays(30)])
            ->whereIn('medicines.id', $ids)
            ->groupBy('medicines.id')
            ->select('medicines.id', DB::raw('SUM(batches.quantity) as near'))
            ->pluck('near', 'medicines.id');

        $labels = [];
        $stock  = [];
        $nearEx = [];

        foreach ($onhand as $row) {
            $labels[] = $row->name;
            $stock[]  = (int) $row->stock;
            $nearEx[] = (int) ($near[$row->id] ?? 0);
        }

        return compact('labels', 'stock', 'nearEx');
    }

    /** For populating the category dropdown. */
    public function categories()
    {
        return DB::table('categories')->select('id', 'name')->orderBy('name')->get();
    }
}
