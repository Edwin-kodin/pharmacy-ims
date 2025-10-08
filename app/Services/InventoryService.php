<?php

namespace App\Services;

use App\Models\{Batch, Medicine};
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /** Add stock into (or create) a batch with moving average cost. */
    public function receiveIntoBatch(int $medicineId, string $batchNo, string $expiryDate, int $qty, float $unitCost): Batch
    {
        return DB::transaction(function () use ($medicineId, $batchNo, $expiryDate, $qty, $unitCost) {
            $batch = Batch::lockForUpdate()->firstOrNew([
                'medicine_id' => $medicineId,
                'batch_no' => $batchNo,
            ]);
            if (!$batch->exists) {
                $batch->fill([
                    'expiry_date' => $expiryDate,
                    'quantity' => 0,
                    'cost_price' => $unitCost,
                ]);
            }
            $newQty = $batch->quantity + $qty;
            $batch->cost_price = $newQty > 0
                ? round((($batch->quantity * $batch->cost_price) + ($qty * $unitCost)) / $newQty, 2)
                : $unitCost;
            $batch->quantity = $newQty;
            $batch->expiry_date = $expiryDate; // keep earliest if you prefer
            $batch->save();
            return $batch;
        });
    }

    /** FEFO deduction across batches. Returns total quantity deducted. */
    public function deductFefo(int $medicineId, int $qty): int
    {
        return DB::transaction(function () use ($medicineId, $qty) {
            $remaining = $qty;
            /** @var \Illuminate\Database\Eloquent\Collection<int, Batch> $batches */
            $batches = Batch::where('medicine_id', $medicineId)
                ->where('quantity', '>', 0)
                ->orderBy('expiry_date')
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($remaining <= 0) break;
                $take = min($batch->quantity, $remaining);
                $batch->decrement('quantity', $take);
                $remaining -= $take;
            }
            if ($remaining > 0) {
                // Not enough stock; in a real app you may throw an exception.
                // Here we just deduct what we can and return the actual deducted amount.
            }
            return $qty - $remaining;
        });
    }
}
