<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_renders_size_recommendation_and_restock_request_for_sold_out_sizes(): void
    {
        $product = Product::factory()->create([
            'name' => 'Sepatu Ukuran Habis',
            'stock' => 0,
            'sizes' => ['40'],
            'is_active' => true,
        ]);
        $product->sizeStocks()->create(['size' => '40', 'stock' => 0]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertSee('Konversi ukuran yang biasa dipakai')
            ->assertSee('Rekomendasi dari panjang kaki')
            ->assertSee('Minta pemberitahuan restock')
            ->assertSee('name="email"', false);
    }
}
