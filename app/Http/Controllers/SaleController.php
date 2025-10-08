<?php

namespace App\Http\Controllers;

use App\Models\{Sale, SaleItem, Medicine};
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request, InventoryService $inventory)
    {
        $payload = $request->validate([
            'sold_at' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($payload, $inventory) {
            $sale = Sale::create([
                'reference' => 'SO-' . Str::upper(Str::random(8)),
                'sold_at' => $payload['sold_at'],
                'total' => 0
            ]);

            $total = 0;
            foreach ($payload['items'] as $it) {
                $deducted = $inventory->deductFefo($it['medicine_id'], $it['quantity']);
                // If deducted < requested, you may want to error out. Here, we proceed with deducted qty.
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $it['medicine_id'],
                    'quantity' => $deducted,
                    'unit_price' => $it['unit_price'],
                ]);
                $total += $deducted * $it['unit_price'];
            }
            $sale->update(['total' => $total]);

            return response()->json($sale->load('items'), 201);
        });
    }
}
