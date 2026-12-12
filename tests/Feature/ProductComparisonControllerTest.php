<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductComparisonControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_add_products_and_compare_their_details(): void
    {
        $firstProduct = Product::factory()->create([
            'name' => 'Runner Pertama',
            'price' => 450000,
            'stock' => 8,
            'sizes' => ['40'],
            'is_active' => true,
        ]);
        $secondProduct = Product::factory()->create([
            'name' => 'Runner Kedua',
            'price' => 600000,
            'stock' => 3,
            'sizes' => ['40'],
            'is_active' => true,
        ]);

        $this->from(route('products'))
            ->post(route('comparison.store', $firstProduct))
            ->assertRedirect(route('comparison.index'))
            ->assertSessionHas('comparison_product_ids', [$firstProduct->id]);

        $this->post(route('comparison.store', $secondProduct))
            ->assertRedirect(route('comparison.index'))
            ->assertSessionHas('comparison_product_ids', [$firstProduct->id, $secondProduct->id]);

        $this->get(route('comparison.index'))
            ->assertOk()
            ->assertSee($firstProduct->name)
            ->assertSee($secondProduct->name)
            ->assertSee('450.000')
            ->assertSee('600.000')
            ->assertSee('Ukuran EU 40')
            ->assertSee('Harga termurah');
    }

    public function test_visitor_cannot_add_a_duplicate_or_more_than_four_products(): void
    {
        $products = Product::factory()->count(5)->create(['is_active' => true]);
        $productIds = $products->take(4)->modelKeys();

        $this->withSession(['comparison_product_ids' => $productIds])
            ->from(route('products'))
            ->post(route('comparison.store', $products[0]))
            ->assertRedirect(route('products'))
            ->assertSessionHas('comparison_product_ids', $productIds)
            ->assertSessionHas('status', 'Produk tersebut sudah ada di daftar perbandingan.');

        $this->withSession(['comparison_product_ids' => $productIds])
            ->from(route('products'))
            ->post(route('comparison.store', $products[4]))
            ->assertRedirect(route('products'))
            ->assertSessionHas('comparison_product_ids', $productIds)
            ->assertSessionHas('error', 'Maksimal 4 produk dapat dibandingkan sekaligus.');
    }

    public function test_visitor_can_remove_one_product_or_clear_the_comparison(): void
    {
        $products = Product::factory()->count(2)->create(['is_active' => true]);

        $this->withSession(['comparison_product_ids' => $products->modelKeys()])
            ->delete(route('comparison.destroy', $products[0]))
            ->assertRedirect(route('comparison.index'))
            ->assertSessionHas('comparison_product_ids', [$products[1]->id]);

        $this->delete(route('comparison.clear'))
            ->assertRedirect(route('comparison.index'))
            ->assertSessionMissing('comparison_product_ids');
    }

    public function test_inactive_products_cannot_be_added_to_comparison(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->post(route('comparison.store', $product))
            ->assertNotFound()
            ->assertSessionMissing('comparison_product_ids');
    }

    public function test_comparison_removes_products_that_are_no_longer_active(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->withSession(['comparison_product_ids' => [$product->id]])
            ->get(route('comparison.index'))
            ->assertOk()
            ->assertDontSee($product->name)
            ->assertSessionHas('comparison_product_ids', []);
    }

    public function test_adding_a_product_removes_inactive_items_before_checking_the_limit(): void
    {
        $inactiveProducts = Product::factory()->count(4)->create(['is_active' => false]);
        $activeProduct = Product::factory()->create(['is_active' => true]);
        $inactiveIds = $inactiveProducts->modelKeys();

        $this->withSession(['comparison_product_ids' => $inactiveIds])
            ->post(route('comparison.store', $activeProduct))
            ->assertRedirect(route('comparison.index'))
            ->assertSessionHas('comparison_product_ids', [$activeProduct->id])
            ->assertSessionHas('status', 'Produk berhasil ditambahkan ke perbandingan.');
    }

    public function test_comparison_session_is_limited_to_four_valid_product_ids(): void
    {
        $products = Product::factory()->count(5)->create(['is_active' => true]);
        $firstFourIds = $products->take(4)->modelKeys();

        $this->withSession(['comparison_product_ids' => $products->modelKeys()])
            ->get(route('comparison.index'))
            ->assertOk()
            ->assertSessionHas('comparison_product_ids', $firstFourIds)
            ->assertSee($products[3]->name)
            ->assertDontSee($products[4]->name);
    }
}
