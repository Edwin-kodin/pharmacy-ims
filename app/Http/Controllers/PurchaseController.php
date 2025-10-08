<?php


namespace App\Http\Controllers;

use App\Models\{Purchase, PurchaseItem};
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function store(Request $request, InventoryService $inventory)
    {
        $payload = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchased_at' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.batch_no' => ['required', 'string'],
            'items.*.expiry_date' => ['required', 'date'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:pending,partial,received']
        ]);

        return DB::transaction(function () use ($payload, $inventory) {
            $purchase = Purchase::create([
                'supplier_id' => $payload['supplier_id'],
                'status' => $payload['status'] ?? 'received',
                'reference' => 'PO-' . Str::upper(Str::random(8)),
                'purchased_at' => $payload['purchased_at'],
                'total' => 0
            ]);

            $total = 0;
            foreach ($payload['items'] as $it) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'medicine_id' => $it['medicine_id'],
                    'batch_no' => $it['batch_no'],
                    'expiry_date' => $it['expiry_date'],
                    'quantity' => $it['quantity'],
                    'unit_cost' => $it['unit_cost'],
                ]);
                $total += $it['quantity'] * $it['unit_cost'];

                // Update/insert stock (moving avg)
                if ($purchase->status !== 'pending') {
                    $inventory->receiveIntoBatch(
                        $it['medicine_id'],
                        $it['batch_no'],
                        $it['expiry_date'],
                        $it['quantity'],
                        $it['unit_cost']
                    );
                }
            }
            $purchase->update(['total' => $total]);
            return response()->json($purchase->load('items'), 201);
        });
    }
}
