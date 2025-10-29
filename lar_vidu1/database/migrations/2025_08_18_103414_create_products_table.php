<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // khóa ngoại tới categories
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            // dữ liệu sản phẩm
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('quantity')->default(0);

            // giá cả
            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('discount', 5, 2)->nullable()->default(0);

            // thông tin thêm
            $table->string('brand')->nullable();
            $table->string('color')->nullable();
            $table->string('position')->nullable(); // hậu vệ, tiền đạo...
            $table->json('features')->nullable();

            // ảnh sản phẩm
            $table->string('image_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
