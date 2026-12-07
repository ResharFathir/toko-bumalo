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
            $table->foreignId('user_id')->constrained();
            $table->string('order_number', 24)->unique();
            $table->string('customer_name', 120);
            $table->string('phone', 25);
            $table->text('address');
            $table->text('notes')->nullable();
            $table->string('payment_method', 30);
            $table->string('payment_status', 30)->default('pending');
            $table->string('status', 30)->default('pending')->index();
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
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
