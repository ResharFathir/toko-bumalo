<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Services\CatalogDescriptions;
use Database\Factories\ProductFactory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['Nike Air Zoom Pegasus 40', 'Nike', 'Pria', 1899000, 18, ['40', '41', '42', '43'], 'assets/images/men-01.jpg'],
            ['Adidas Ultraboost Light', 'Adidas', 'Wanita', 2599000, 12, ['37', '38', '39', '40'], 'assets/images/women-01.jpg'],
            ['Puma Velocity Nitro 3', 'Puma', 'Pria', 1699000, 7, ['40', '41', '42', '43'], 'assets/images/men-02.jpg'],
            ['Mills Energetic Solar', 'Mills', 'Unisex', 699000, 24, ['39', '40', '41', '42', '43'], 'assets/images/men-03.jpg'],
            ['Ortuseight Hyperblast', 'Ortuseight', 'Wanita', 899000, 4, ['37', '38', '39', '40'], 'assets/images/women-02.jpg'],
            ['Nike Star Runner Kids', 'Nike', 'Anak-anak', 799000, 15, ['30', '31', '32', '33'], 'assets/images/kid-01.jpg'],
            ['Asics Gel Contend 9', 'Asics', 'Unisex', 1199000, 0, ['39', '40', '41', '42'], 'assets/images/men-01.jpg'],
            ['Adidas Runfalcon 3.0', 'Adidas', 'Anak-anak', 749000, 9, ['29', '30', '31', '32'], 'assets/images/kid-02.jpg'],
        ];

        foreach ($products as [$name, $brand, $category, $price, $stock, $sizes, $image]) {
            $description = CatalogDescriptions::forProduct($name, $brand, $category, 0);
            $product = Product::updateOrCreate(['name' => $name], compact('brand', 'category', 'price', 'stock', 'sizes', 'description', 'image') + ['is_active' => true]);
            $stockPerSize = intdiv($stock, count($sizes));
            $remainingStock = $stock % count($sizes);

            foreach ($sizes as $index => $size) {
                $product->sizeStocks()->updateOrCreate(
                    ['size' => $size],
                    ['stock' => $stockPerSize + ($index < $remainingStock ? 1 : 0)],
                );
            }

            $product->sizeStocks()->whereNotIn('size', $sizes)->delete();
        }

        $additionalProducts = Product::factory()
            ->count(max(0, 100 - Product::query()->count()))
            ->create();

        foreach ($additionalProducts as $product) {
            $name = ProductFactory::catalogName($product->brand, $product->category, $product->id);
            $product->update([
                'name' => $name,
                'description' => CatalogDescriptions::forProduct($name, $product->brand, $product->category, $product->id),
            ]);
            $stockPerSize = intdiv($product->stock, count($product->sizes));
            $remainingStock = $product->stock % count($product->sizes);
            $sizeStocks = [];

            foreach ($product->sizes as $index => $size) {
                $sizeStocks[] = [
                    'size' => $size,
                    'stock' => $stockPerSize + ($index < $remainingStock ? 1 : 0),
                ];
            }

            $product->sizeStocks()->createMany($sizeStocks);
        }
    }
}
