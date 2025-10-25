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
        Schema::create('catalogues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('catalogues')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('level')->default(1);

            $table->string('code', 50)->nullable()->unique();
            $table->string('name');
            $table->string('slug')->unique();

            $table->text('description')->nullable();
            $table->longText('content')->nullable();

            $table->string('image')->nullable();
            $table->string('banner')->nullable();

            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();

            $table->integer('position')->default(0);
            $table->boolean('is_featured')->default(false);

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
        Schema::dropIfExists('catalogues');
    }
};
