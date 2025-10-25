<?php

use App\Models\Brand;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Brand::class)->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('sku')->unique();
            $table->string('gtin', 20)->nullable()->comment('GTIN/UPC/EAN/ISBN');

            // 👉 Luôn có giá (simple nhập trực tiếp, variant copy từ biến thể mặc định)
            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('sale_price', 15, 2)->nullable();

            $table->dateTime('sale_start_date')->nullable();
            $table->dateTime('sale_end_date')->nullable();

            $table->string('thumbnail')->nullable();
            $table->string('video')->nullable();

            $table->enum('type', ['simple', 'variant'])->default('simple');
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'pre_order'])->default('in_stock');

            // 👉 simple product thì có stock_quantity riêng
            $table->integer('stock_quantity')->default(0);
            $table->boolean('manage_stock')->default(false);

            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();

            $table->unsignedInteger('max_per_order')->default(0)->comment('Giới hạn số lượng mua tối đa mỗi đơn hàng');
            $table->unsignedInteger('low_stock_threshold')->default(0)->comment('Ngưỡng sắp hết hàng');

            $table->boolean('is_featured')->default(false);
            $table->boolean('published')->default(false);

            $table->text('excerpt')->nullable();
            $table->longText('description')->nullable();

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
