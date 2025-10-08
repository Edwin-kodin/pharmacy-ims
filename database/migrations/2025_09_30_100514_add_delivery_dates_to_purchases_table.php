<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->date('expected_at')->nullable()->after('purchased_at');
            $table->date('received_at')->nullable()->after('expected_at');
        });
    }
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['expected_at', 'received_at']);
        });
    }
};
