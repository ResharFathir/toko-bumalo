<?php

namespace Database\Seeders;

use App\Models\HomeSlide;
use App\Models\Product;
use Illuminate\Database\Seeder;

class HomeSlideSeeder extends Seeder
{
    public function run(): void
    {
        if (HomeSlide::query()->exists()) {
            return;
        }

        Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->take(4)
            ->get()
            ->each(function (Product $product, int $index): void {
                HomeSlide::create([
                    'product_id' => $product->id,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            });
    }
}
