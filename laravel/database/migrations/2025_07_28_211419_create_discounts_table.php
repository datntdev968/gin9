<?php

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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();

            $table->enum('type', ['percentage', 'fixed', 'free_shipping'])->default('percentage');
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->decimal('max_discount_value', 10, 2)->nullable();

            $table->decimal('min_order_value', 10, 2)->default(0);

            $table->integer('usage_limit')->nullable();
            $table->integer('usage_limit_per_user')->nullable();

            $table->enum('applies_to', ['all_order', 'order_amount_from', 'product_collection', 'product_catalogue', 'product', 'customer', 'variant', 'once_per_customer'])->default('all_order');

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->boolean('published')->default(false);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
