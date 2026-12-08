<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_a_compare_at_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Sepatu Promo',
                'brand' => 'Bumalo',
                'category' => 'Pria',
                'price' => 450000,
                'compare_at_price' => 600000,
                'size_stocks' => [
                    ['size' => '40', 'stock' => 3],
                ],
                'is_active' => 1,
            ]);

        $response->assertRedirectToRoute('admin.products.index');
        $this->assertDatabaseHas('products', [
            'name' => 'Sepatu Promo',
            'price' => 450000,
            'compare_at_price' => 600000,
            'stock' => 3,
        ]);
        $this->assertModelExists(Product::query()->where('name', 'Sepatu Promo')->firstOrFail());
    }

    public function test_admin_cannot_set_compare_at_price_below_the_sale_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Sepatu Promo Tidak Valid',
                'brand' => 'Bumalo',
                'category' => 'Pria',
                'price' => 450000,
                'compare_at_price' => 400000,
                'size_stocks' => [
                    ['size' => '40', 'stock' => 3],
                ],
            ]);

        $response->assertRedirectBackWithErrors(['compare_at_price']);
        $this->assertDatabaseMissing('products', ['name' => 'Sepatu Promo Tidak Valid']);
    }
}
