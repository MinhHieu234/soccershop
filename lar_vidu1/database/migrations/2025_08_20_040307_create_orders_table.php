<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
    $table->id(); // BIGINT UNSIGNED
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // liên kết user
    $table->string('name');
    $table->string('address');
    $table->string('phone');
    $table->decimal('total_price', 15, 2);
    $table->string('status')->default('pending');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
