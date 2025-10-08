<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('unit')->default('tablet'); // tablet, capsule, bottle...
            $table->unsignedInteger('reorder_level')->default(0);
            $table->decimal('default_cost_price', 12, 2)->default(0);
            $table->decimal('default_sell_price', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0); // percent
            $table->timestamps();
            $table->unique(['category_id', 'name']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
