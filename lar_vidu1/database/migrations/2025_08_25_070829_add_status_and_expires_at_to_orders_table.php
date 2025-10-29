<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        if (!Schema::hasColumn('orders', 'expires_at')) {
            $table->timestamp('expires_at')->nullable()->after('total_price');
        }
        // ❌ Bỏ dòng thêm status vì đã có ở create_orders_table
        // $table->string('status')->default('pending')->after('expires_at');
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn('expires_at');
        // ❌ Không cần drop status ở đây
    });
}

    
};
