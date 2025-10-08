<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create only the child table; assume `purchases` and `medicines` already exist
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();

            // FK to purchases
            $table->foreignId('purchase_id')
                ->constrained('purchases')
                ->cascadeOnDelete();

            // FK to medicines
            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->cascadeOnDelete();

            $table->string('batch_no');
            $table->date('expiry_date');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 12, 2);
            $table->timestamps();

            // Optional helpful indexes
            $table->index(['medicine_id', 'batch_no']);
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items'); // Do NOT drop `purchases` here
    }
};
