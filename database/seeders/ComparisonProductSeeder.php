<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Services\CatalogDescriptions;
use Illuminate\Database\Seeder;

class ComparisonProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pria', 'sizes' => ['39', '40', '41', '42', '43'], 'image' => 'assets/images/men-01.jpg'],
            ['name' => 'Wanita', 'sizes' => ['36', '37', '38', '39', '40'], 'image' => 'assets/images/women-01.jpg'],
            ['name' => 'Anak-anak', 'sizes' => ['29', '30', '31', '32', '33'], 'image' => 'assets/images/kid-01.jpg'],
            ['name' => 'Unisex', 'sizes' => ['39', '40', '41', '42', '43'], 'image' => 'assets/images/men-03.jpg'],
        ];
        $brands = ['Nike', 'Adidas', 'Puma', 'Asics', 'New Balance', 'Mills', 'Ortuseight'];
        $models = [
            'Nike' => ['Air Zoom Pulse', 'Street Runner', 'Flex Motion', 'Trail Sprint', 'Court Pace'],
            'Adidas' => ['Runflex Light', 'Cloud Runner', 'Speed Motion', 'Street Flex', 'Pace Pro'],
            'Puma' => ['Nitro Velocity', 'Urban Racer', 'Flex Drive', 'Rapid Pulse', 'Court Runner'],
            'Asics' => ['Gel Venture', 'Road Sprint', 'Dynamic Pace', 'Trail Flex', 'Swift Runner'],
            'New Balance' => ['Fresh Step', 'Balance Runner', 'Urban Pace', 'Flex Ride', 'Motion Core'],
            'Mills' => ['Energetic Move', 'Neo Runner', 'Prime Flex', 'Urban Sprint', 'Active Pace'],
            'Ortuseight' => ['Hyperdrive', 'Aero Pace', 'Catalyst Run', 'Hypersonic Flex', 'Solar Runner'],
        ];

        for ($number = 1; $number <= 200; $number++) {
            $category = $categories[($number - 1) % count($categories)];
            $brand = $brands[($number - 1) % count($brands)];
            $price = 350000 + (($number * 47) % 25) * 50000;
            $stock = ($number * 7) % 31;
            $legacyName = sprintf('Dataset Demo Sepatu %03d', $number);
            $brandCycle = intdiv($number - 1, count($brands));
            $name = sprintf(
                '%s %s %02d',
                $brand,
                $models[$brand][$brandCycle % count($models[$brand])],
                intdiv($brandCycle, count($models[$brand])) + 1,
            );

            $attributes = [
                'name' => $name,
                'brand' => $brand,
                'category' => $category['name'],
                'price' => $price,
                'compare_at_price' => $number % 3 === 0 ? $price + 150000 : null,
                'stock' => $stock,
                'sizes' => $category['sizes'],
                'description' => CatalogDescriptions::forProduct($name, $brand, $category['name'], $number),
                'image' => $category['image'],
                'is_active' => true,
            ];
            $product = Product::query()->where('name', $legacyName)->first();

            if ($product) {
                $product->update($attributes);
            } else {
                $product = Product::updateOrCreate(['name' => $name], $attributes);
            }

            $stockPerSize = intdiv($stock, count($category['sizes']));
            $remainingStock = $stock % count($category['sizes']);

            foreach ($category['sizes'] as $index => $size) {
                $product->sizeStocks()->updateOrCreate(
                    ['size' => $size],
                    ['stock' => $stockPerSize + ($index < $remainingStock ? 1 : 0)],
                );
            }
        }
    }
}
