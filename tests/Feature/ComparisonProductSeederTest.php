<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ComparisonProductSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComparisonProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_names_are_unique_and_match_the_product_category(): void
    {
        $this->seed(ProductSeeder::class);
        $this->assertSame(100, Product::distinct()->count('name'));
        $this->assertDatabaseHas('products', ['name' => 'Nike Air Zoom Pegasus 40']);
        foreach (Product::where('id', '>', 8)->get() as $product) {
            $category = $product->category === 'Anak-anak' ? 'Anak' : $product->category;
            $this->assertSame(sprintf('%s Sneakers %s %03d', $product->brand, $category, $product->id), $product->name);
        }
    }

    public function test_seeder_adds_200_named_products_and_renames_legacy_records_without_duplicates(): void
    {
        Product::factory()->create(['name' => 'Produk Toko yang Sudah Ada']);
        $legacyProduct = Product::factory()->create(['name' => 'Dataset Demo Sepatu 172']);

        $this->seed(ComparisonProductSeeder::class);

        $this->assertSame(201, Product::query()->count());
        $this->assertSame(0, Product::query()->where('name', 'like', 'Dataset Demo Sepatu %')->count());
        $this->assertSame($legacyProduct->id, Product::query()->where('name', 'Asics Swift Runner 05')->value('id'));

        $firstDemoProduct = Product::query()->where('name', 'Nike Air Zoom Pulse 01')->firstOrFail();
        $this->assertStringContainsString($firstDemoProduct->name, $firstDemoProduct->description);
        $this->assertSame(0, Product::where('description', 'like', 'Produk contoh%')->count());
        $this->assertSame(200, Product::where('name', '!=', 'Produk Toko yang Sudah Ada')->distinct()->count('description'));
        $this->assertDatabaseHas('product_sizes', [
            'product_id' => $firstDemoProduct->id,
            'size' => '39',
            'stock' => 2,
        ]);

        $this->seed(ComparisonProductSeeder::class);

        $this->assertSame(201, Product::query()->count());
        $this->assertSame(0, Product::query()->where('name', 'like', 'Dataset Demo Sepatu %')->count());
    }
}
