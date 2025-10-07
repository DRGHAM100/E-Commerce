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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string("first_name")->nullable();
            $table->string("last_name")->nullable();
            $table->string("company_name")->nullable();
            $table->string("country")->nullable();
            $table->string("street_address")->nullable();
            $table->string("apartment")->nullable();
            $table->string("city")->nullable();
            $table->string("state")->nullable();
            $table->string("postcode")->nullable();
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->text("order_notes")->nullable();
            $table->string("status")->nullable();
            $table->foreignId('shipping_id')->nullable()->constrained('shipping_charges');
            $table->decimal('shipping_amount',8,2);
            $table->foreignId('discount_id')->nullable()->constrained('discounts');
            $table->string("coupon_code")->nullable();
            $table->string("payment_method")->nullable();
            $table->decimal('subtotal',8,2);
            $table->decimal('discount',8,2);
            $table->decimal('total',8,2);
            $table->boolean('is_paid')->default(false);
            $table->string('payment_provider')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('payment_data')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
