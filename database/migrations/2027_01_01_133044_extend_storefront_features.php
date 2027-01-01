<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->string('sport', 40)->nullable()->index();
            $t->string('variant_group', 80)->nullable()->index();
            $t->string('color', 50)->nullable();
            $t->json('gallery')->nullable();
            $t->decimal('flash_price', 12, 2)->nullable();
            $t->dateTime('flash_start')->nullable();
            $t->dateTime('flash_end')->nullable()->index();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->text('payment_url')->nullable();
            $t->decimal('return_amount', 14, 2)->default(0);
        });
        Schema::table('order_items', function (Blueprint $t) {
            $t->unsignedInteger('return_qty')->default(0);
        });
        Schema::table('stock_alerts', function (Blueprint $t) {
            $t->timestamp('notified_at')->nullable();
        });
        Schema::table('store_settings', function (Blueprint $t) {
            $t->json('shipping_zones')->nullable();
        });
        Schema::create('banners', function (Blueprint $t) {
            $t->id();
            $t->string('image');
            $t->string('label');
            $t->string('headline');
            $t->string('second_line');
            $t->string('button');
            $t->string('target');
            $t->integer('position');
            $t->boolean('active');
            $t->dateTime('starts_at')->nullable();
            $t->dateTime('ends_at')->nullable();
        });
        foreach ([
            ['run-club', 'Bumalo Run Club', 'Temukan', 'Ritmemu', 'Jelajahi Koleksi', '/products'],
            ['street', 'Street Style', 'Gaya', 'Harian', 'Belanja Adidas', '/products?brand=Adidas'],
            ['track', 'New Balance', 'Siap', 'Bergerak', 'Lihat New Balance', '/products?brand=New+Balance'],
        ] as $index => [$image,$label,$headline,$second_line,$button,$target]) {
            DB::table('banners')->insert(compact('label', 'headline', 'second_line', 'button', 'target') + [
                'image' => "assets/images/$image.webp", 'position' => $index + 1, 'active' => true,
            ]);
        }

        foreach (['Futsal' => ['futsal'], 'Basket' => ['basket'], 'Training' => ['training', 'gym'], 'Running' => ['lari', 'running', 'runner', ' run ', 'pegasus', 'ultraboost', 'velocity nitro', 'runfalcon'], 'Lifestyle' => ['kasual', 'lifestyle', 'street', 'urban']] as $sport => $words) {
            foreach ($words as $word) {
                DB::table('products')->whereNull('sport')->where(function ($q) use ($word) {
                    $q->whereRaw('LOWER(name) LIKE ?', ['%'.$word.'%'])->orWhereRaw('LOWER(description) LIKE ?', ['%'.$word.'%']);
                })->update(['sport' => $sport]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::table('products', function (Blueprint $t) {
            foreach (['sport', 'variant_group', 'flash_end'] as $column) {
                $t->dropIndex([$column]);
            }
            $t->dropColumn(['sport', 'variant_group', 'color', 'gallery', 'flash_price', 'flash_start', 'flash_end']);
        });
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['payment_url', 'return_amount']));
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn('return_qty'));
        Schema::table('stock_alerts', fn (Blueprint $t) => $t->dropColumn('notified_at'));
        Schema::table('store_settings', fn (Blueprint $t) => $t->dropColumn('shipping_zones'));
    }
};
