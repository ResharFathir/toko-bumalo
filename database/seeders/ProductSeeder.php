<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['Nike Air Zoom Pegasus 40', 'Nike', 'Pria', 1899000, 18, ['40', '41', '42', '43'], 'Sepatu lari responsif untuk latihan harian.', 'assets/images/men-01.jpg'],
            ['Adidas Ultraboost Light', 'Adidas', 'Wanita', 2599000, 12, ['37', '38', '39', '40'], 'Dukungan empuk dan ringan untuk jarak jauh.', 'assets/images/women-01.jpg'],
            ['Puma Velocity Nitro 3', 'Puma', 'Pria', 1699000, 7, ['40', '41', '42', '43'], 'Sepatu lari dengan grip stabil di berbagai permukaan.', 'assets/images/men-02.jpg'],
            ['Mills Energetic Solar', 'Mills', 'Unisex', 699000, 24, ['39', '40', '41', '42', '43'], 'Sepatu olahraga lokal yang nyaman untuk aktivitas sehari-hari.', 'assets/images/men-03.jpg'],
            ['Ortuseight Hyperblast', 'Ortuseight', 'Wanita', 899000, 4, ['37', '38', '39', '40'], 'Sepatu training ringan untuk gym dan olahraga indoor.', 'assets/images/women-02.jpg'],
            ['Nike Star Runner Kids', 'Nike', 'Anak-anak', 799000, 15, ['30', '31', '32', '33'], 'Sepatu olahraga anak dengan bantalan nyaman.', 'assets/images/kid-01.jpg'],
            ['Asics Gel Contend 9', 'Asics', 'Unisex', 1199000, 0, ['39', '40', '41', '42'], 'Sepatu lari harian dengan bantalan gel.', 'assets/images/men-01.jpg'],
            ['Adidas Runfalcon 3.0', 'Adidas', 'Anak-anak', 749000, 9, ['29', '30', '31', '32'], 'Pilihan tangguh untuk kegiatan aktif anak.', 'assets/images/kid-02.jpg'],
        ];

        foreach ($products as [$name, $brand, $category, $price, $stock, $sizes, $description, $image]) {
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
