<?php

namespace Tests\Feature;

use App\Models\HomeSlide;
use App\Models\Product;
use Database\Seeders\HomeSlideSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSlideSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_initial_slides_from_active_products_once(): void
    {
        $firstProduct = Product::factory()->create(['name' => 'Produk Pertama']);
        $secondProduct = Product::factory()->create(['name' => 'Produk Kedua']);
        Product::factory()->create(['name' => 'Produk Nonaktif', 'is_active' => false]);

        $this->seed(HomeSlideSeeder::class);

        $this->assertDatabaseCount('home_slides', 2);
        $this->assertDatabaseHas('home_slides', [
            'product_id' => $firstProduct->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('home_slides', [
            'product_id' => $secondProduct->id,
            'sort_order' => 2,
        ]);

        $this->seed(HomeSlideSeeder::class);

        $this->assertDatabaseCount('home_slides', 2);
        $this->assertSame(2, HomeSlide::query()->count());
    }
}
