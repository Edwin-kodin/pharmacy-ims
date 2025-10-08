<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Category, Medicine, Batch, Supplier, Purchase, PurchaseItem, Sale, SaleItem};
use Illuminate\Support\Str;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $cats = collect(['Pain Relief', 'Antibiotics', 'Vitamins', 'Diabetes'])
            ->map(fn($name) => Category::create(['name' => $name]));

        $meds = collect([
            ['Paracetamol', 'PARA-500', 'tablet', 50],
            ['Amoxicillin', 'AMOX-250', 'capsule', 30],
            ['Ibuprofen', 'IBU-200', 'tablet', 40],
            ['Vitamin C', 'VITC-1000', 'tablet', 20],
        ])->map(function ($m) use ($cats) {
            return Medicine::create([
                'category_id' => $cats->random()->id,
                'name' => $m[0],
                'sku'  => $m[1],
                'unit' => $m[2],
                'reorder_level' => $m[3],
                'default_cost_price' => 1.20,
                'default_sell_price' => 2.50,
                'tax_rate' => 0
            ]);
        });

        $supplier = Supplier::create(['name' => 'HealthSupplies Ltd', 'email' => 'info@hs.test']);

        // Create a purchase that creates batches
        $purchase = Purchase::create([
            'supplier_id' => $supplier->id,
            'status' => 'received',
            'reference' => 'PO-' . Str::upper(Str::random(6)),
            'purchased_at' => now()->subDays(10),
            'total' => 0
        ]);

        foreach ($meds as $med) {
            $qty = rand(80, 200);
            $unitCost = rand(100, 300) / 100; // 1.00 - 3.00
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'medicine_id' => $med->id,
                'batch_no' => 'B' . rand(10000, 99999),
                'expiry_date' => Carbon::now()->addMonths(rand(4, 12))->startOfMonth(),
                'quantity' => $qty,
                'unit_cost' => $unitCost
            ]);
            Batch::create([
                'medicine_id' => $med->id,
                'batch_no' => 'B' . rand(10000, 99999),
                'expiry_date' => Carbon::now()->addMonths(rand(4, 12))->startOfMonth(),
                'quantity' => $qty,
                'cost_price' => $unitCost
            ]);
        }

        // Simple sales over the last week
        for ($d = 6; $d >= 0; $d--) {
            $sale = Sale::create([
                'reference' => 'SO-' . Str::upper(Str::random(6)),
                'sold_at' => now()->subDays($d),
                'total' => 0
            ]);
            foreach ($meds->random(2) as $med) {
                $qty = rand(10, 30);
                $price = $med->default_sell_price;
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $med->id,
                    'quantity' => $qty,
                    'unit_price' => $price
                ]);
                // Deduct from earliest-expiring batch (very simplified for seeding)
                $batch = Batch::where('medicine_id', $med->id)->orderBy('expiry_date')->first();
                if ($batch) {
                    $take = min($batch->quantity, $qty);
                    $batch->decrement('quantity', $take);
                }
                $sale->increment('total', $qty * $price);
            }
        }
    }
}
