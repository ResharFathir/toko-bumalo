<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_by_price_range_and_discounted_products(): void
    {
        $discounted = Product::factory()->create([
            'name' => 'Sepatu Diskon',
            'price' => 450000,
            'compare_at_price' => 600000,
            'is_active' => true,
        ]);
        $regular = Product::factory()->create([
            'name' => 'Sepatu Reguler',
            'price' => 500000,
            'compare_at_price' => null,
            'is_active' => true,
        ]);
        $outsideRange = Product::factory()->create([
            'name' => 'Sepatu Premium',
            'price' => 700000,
            'compare_at_price' => 800000,
            'is_active' => true,
        ]);

        $response = $this->get(route('products', [
            'min_price' => 400000,
            'max_price' => 650000,
            'discounted' => 1,
        ]));

        $response->assertOk()
            ->assertSee($discounted->name)
            ->assertDontSee($regular->name)
            ->assertDontSee($outsideRange->name)
            ->assertSee('-25%');
    }

    public function test_catalog_rejects_a_maximum_price_below_the_minimum(): void
    {
        $response = $this->from(route('products'))->get(route('products', [
            'min_price' => 700000,
            'max_price' => 500000,
        ]));

        $response->assertRedirectBackWithErrors([
            'max_price' => 'Harga maksimum harus sama atau lebih tinggi dari harga minimum.',
        ]);
    }
}
