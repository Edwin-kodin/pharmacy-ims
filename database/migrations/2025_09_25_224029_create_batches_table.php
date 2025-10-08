<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
            $table->string('batch_no');
            $table->date('expiry_date')->index();
            $table->integer('quantity')->default(0); // on hand
            $table->decimal('cost_price', 12, 2)->default(0); // per-unit cost (moving avg)
            $table->timestamps();
            $table->unique(['medicine_id', 'batch_no']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
