<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhotoDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_photo_sources_and_upload_priority(): void
    {
        $product = Product::factory()->create(['name' => 'Nike Air Zoom Pegasus 40', 'brand' => 'Nike', 'image' => 'assets/images/men-01.jpg']);
        $this->assertFalse($product->isReferencePhoto());
        $this->assertStringEndsWith('/assets/shoes/peg.webp', $product->imageUrl());
        $product->update(['name' => 'Nike Street Runner 05']);
        $this->assertTrue($product->isReferencePhoto());
        $this->get(route('products.show', $product))->assertOk()->assertDontSee('Foto referensi')->assertDontSee('Sumber foto')->assertSee($product->imageUrl());
        $this->get(route('products'))->assertOk()->assertDontSee('Foto referensi')->assertSee($product->imageUrl());
        $product->update(['image' => 'products/milik-toko.jpg']);
        $this->assertFalse($product->isReferencePhoto());
        $this->assertStringEndsWith('/storage/products/milik-toko.jpg', $product->imageUrl());
    }

    public function test_local_store_uses_updated_brand_and_has_no_external_chat(): void
    {
        $product = Product::factory()->create(['is_active' => true]);
        $this->get(route('products.show', $product))
            ->assertOk()->assertSee('Bumalo.id')->assertSee('Simpan Favorit')
            ->assertDontSee('Tanya Admin')->assertDontSee('wa.me/');
        $this->get(route('contact'))->assertOk()->assertSee(route('contact.store'))->assertDontSee('WhatsApp');
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('admin.dashboard'))
            ->assertOk()->assertSee('Bumalo.id')->assertSee('<dialog class="admin-sidebar"', false)
            ->assertSee('aria-haspopup="dialog"', false)->assertSee('sidebar.showModal()', false);
    }

    public function test_local_photos_are_valid_and_resolve_to_the_correct_brand(): void
    {
        $catalog = json_decode(file_get_contents(resource_path('shoe-photos.json')), true);
        foreach ($catalog['photos'] as $key => $photo) {
            $this->assertSame('image/webp', getimagesize(public_path("assets/shoes/$key.webp"))['mime']);
        }
        foreach ($catalog['slots'] as $brand => $slots) {
            foreach ($slots as $key) {
                $this->assertSame($brand, $catalog['photos'][$key]['brand']);
            }
        }
    }

    public function test_dashboard_stock_links_separate_zero_from_low_and_show_tasks(): void
    {
        foreach ([0, 1, 5, 6] as $stock) {
            Product::factory()->create(['stock' => $stock]);
        }
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('admin.dashboard'))
            ->assertOk()->assertSee('Perlu ditindaklanjuti')->assertSee('Verifikasi transfer')
            ->assertViewHas('lowStockCount', 2)->assertViewHas('soldOutCount', 1)
            ->assertSee(route('admin.products.index', ['stock' => 'out']))
            ->assertSee(route('admin.orders.index', ['queue' => 'return']));
    }
}
