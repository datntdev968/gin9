<?php

use App\Models\Product;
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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Product::class)->constrained()->cascadeOnDelete();

            $table->string('sku')->unique();
            $table->string('gtin', 20)->nullable()->comment('GTIN/UPC/EAN/ISBN');

            $table->string('thumbnail')->nullable();

            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('sale_price', 15, 2)->nullable();

            $table->integer('stock_quantity')->default(0);
            $table->boolean('manage_stock')->default(false);
            $table->unsignedInteger('low_stock_threshold')->default(0)->comment('Ngưỡng sắp hết hàng');

            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();

            $table->dateTime('sale_start_date')->nullable();
            $table->dateTime('sale_end_date')->nullable();

            $table->string('description')->nullable();

            $table->boolean('is_default')->default(false)->comment('Biến thể mặc định, giá sẽ sync lên bảng products');
            $table->boolean('published')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
