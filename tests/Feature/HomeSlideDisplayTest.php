<?php

namespace Tests\Feature;

use App\Models\HomeSlide;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSlideDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_active_admin_selected_products_in_order_without_counter_or_pause_control(): void
    {
        $firstSlideProduct = Product::factory()->create(['name' => 'Pilihan Slider Pertama']);
        $secondSlideProduct = Product::factory()->create(['name' => 'Pilihan Slider Kedua']);
        $inactiveProduct = Product::factory()->create(['name' => 'Produk Tidak Aktif', 'is_active' => false]);

        HomeSlide::create(['product_id' => $secondSlideProduct->id, 'sort_order' => 2, 'is_active' => true]);
        HomeSlide::create(['product_id' => $firstSlideProduct->id, 'sort_order' => 1, 'is_active' => true]);
        HomeSlide::create(['product_id' => $inactiveProduct->id, 'sort_order' => 0, 'is_active' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([$firstSlideProduct->name, $secondSlideProduct->name])
            ->assertDontSee($inactiveProduct->name)
            ->assertSee('data-slider-next', false)
            ->assertSee('data-slider-to', false)
            ->assertSee('setInterval', false)
            ->assertDontSee('data-slider-current', false)
            ->assertDontSee('data-slider-toggle', false)
            ->assertDontSee('01 / 04', false);
    }

    public function test_homepage_escapes_selected_product_names(): void
    {
        $product = Product::factory()->create(['name' => '<script>alert("slider")</script>']);
        HomeSlide::create(['product_id' => $product->id, 'sort_order' => 1, 'is_active' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;slider&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("slider")</script>', false);
    }
}
