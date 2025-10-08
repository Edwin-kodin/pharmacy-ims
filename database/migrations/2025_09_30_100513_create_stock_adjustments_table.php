<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['damaged', 'lost', 'found', 'correction']);
            $table->integer('quantity'); // positive numbers; use 'lost'/'damaged' types for meaning
            $table->string('reason')->nullable();
            $table->timestamp('adjusted_at')->useCurrent();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
