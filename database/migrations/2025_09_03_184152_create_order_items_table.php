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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('product_price',8,2);
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->string('color_name')->nullable();
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes');
            $table->string('size_name')->nullable();
            $table->decimal('size_price',8,2)->nullable();
            $table->integer('quantity');
            $table->decimal('total_price',8,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
