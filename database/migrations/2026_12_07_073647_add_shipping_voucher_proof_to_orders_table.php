<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('shipping_method', 40)->default('pickup')->after('notes');
            $table->decimal('shipping_cost', 12, 2)->default(0)->after('shipping_method');
            $table->string('voucher_code', 40)->nullable()->after('shipping_cost');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('voucher_code');
            $table->decimal('total', 12, 2)->default(0)->after('subtotal');
            $table->string('payment_proof')->nullable()->after('payment_status');
        });

        DB::table('orders')->where('total', 0)->update([
            'total' => DB::raw('subtotal'),
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'shipping_method',
                'shipping_cost',
                'voucher_code',
                'discount_amount',
                'total',
                'payment_proof',
            ]);
        });
    }
};
