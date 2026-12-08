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
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('courier_name', 120)->nullable()->after('shipping_method');
            $table->string('tracking_number', 100)->nullable()->after('courier_name');
            $table->string('tracking_url', 2048)->nullable()->after('tracking_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['courier_name', 'tracking_number', 'tracking_url']);
        });
    }
};
