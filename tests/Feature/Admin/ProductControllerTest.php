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

    public function test_admin_product_listing_paginates_and_preserves_search_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        for ($number = 1; $number <= 21; $number++) {
            $createdAt = now()->subMinutes($number);
            Product::factory()->create([
                'name' => sprintf('Pagination Sepatu %02d', $number),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['q' => 'Pagination Sepatu']))
            ->assertOk()
            ->assertSee('Halaman 1 dari 3')
            ->assertSee('class="pagination"', false)
            ->assertSee('q=Pagination', false)
            ->assertSee('Pagination Sepatu 01')
            ->assertDontSee('Pagination Sepatu 11');

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['q' => 'Pagination Sepatu', 'page' => 2]))
            ->assertOk()
            ->assertSee('Halaman 2 dari 3')
            ->assertSee('Pagination Sepatu 11')
            ->assertDontSee('Pagination Sepatu 01');
    }
}
