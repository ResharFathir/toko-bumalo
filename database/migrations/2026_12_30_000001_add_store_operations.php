<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('blocked')->default(false);
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->timestamp('due_at')->nullable()->index();
            $t->string('proof_note')->nullable();
            $t->string('return_reason')->nullable();
            $t->string('return_status')->nullable();
            $t->string('bank_details')->nullable();
        });
        Schema::create('store_settings', function (Blueprint $t) {
            $t->id();
            $t->string('bank');
            $t->unsignedInteger('local');
            $t->unsignedInteger('regular');
            $t->unsignedInteger('hours');
        });
        Schema::create('store_events', function (Blueprint $t) {
            $t->id();
            $t->string('actor');
            $t->string('message', 600);
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->unsignedBigInteger('order_id')->nullable();
            $t->timestamp('created_at');
        });
        Schema::create('addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->string('recipient');
            $t->string('phone');
            $t->text('address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('store_events');
        Schema::dropIfExists('store_settings');
        Schema::table('orders', function (Blueprint $t) {
            $t->dropIndex(['due_at']);
            $t->dropColumn(['due_at', 'proof_note', 'return_reason', 'return_status', 'bank_details']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn('blocked');
        });
    }
};
