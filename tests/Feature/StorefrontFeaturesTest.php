<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\HomeSlide;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createProductWithSizes(array $attributes = [], array $sizeStocks = ['40' => 5, '41' => 3]): Product
    {
        $product = Product::factory()->create(array_merge([
            'price' => 500000,
            'stock' => array_sum($sizeStocks),
            'sizes' => array_keys($sizeStocks),
            'is_active' => true,
        ], $attributes));

        foreach ($sizeStocks as $size => $stock) {
            $product->sizeStocks()->create(['size' => (string) $size, 'stock' => $stock]);
        }

        return $product;
    }

    public function test_catalog_filters_by_size_in_stock_and_sort(): void
    {
        $cheap = $this->createProductWithSizes(['name' => 'Sepatu Hemat', 'price' => 300000], ['40' => 2]);
        $expensive = $this->createProductWithSizes(['name' => 'Sepatu Pro', 'price' => 1500000], ['42' => 4]);
        $outOfStock = $this->createProductWithSizes(['name' => 'Sepatu Habis', 'price' => 400000], ['40' => 0]);

        $response = $this->get(route('products', ['size' => '40', 'in_stock' => '1', 'sort' => 'price_asc']));

        $response->assertOk();
        $response->assertSee($cheap->name);
        $response->assertDontSee($expensive->name);
        $response->assertDontSee($outOfStock->name);
    }

    public function test_customer_can_toggle_wishlist_and_view_wishlist_page(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProductWithSizes(['name' => 'Bumalo Runner']);

        $this->actingAs($customer)
            ->postJson(route('wishlist.toggle', $product))
            ->assertOk()
            ->assertJson(['wishlisted' => true, 'count' => 1]);

        $this->actingAs($customer)
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Bumalo Runner');

        $this->actingAs($customer)
            ->postJson(route('wishlist.toggle', $product))
            ->assertOk()
            ->assertJson(['wishlisted' => false, 'count' => 0]);
    }

    public function test_customer_can_apply_voucher_and_checkout_with_shipping_and_cancel_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProductWithSizes(['name' => 'Nike Zoom', 'price' => 600000], ['41' => 5]);
        $voucher = Voucher::create([
            'code' => 'BUMALO10',
            'name' => 'Diskon 10%',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 500000,
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'size' => '41',
                'quantity' => 2,
            ])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($customer)
            ->post(route('cart.voucher.apply'), ['code' => 'bumalo10'])
            ->assertRedirect();

        $this->actingAs($customer)
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('BUMALO10');

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'customer_name' => 'Budi Santoso',
                'phone' => '08123456789',
                'address' => 'Jl. Sudirman No. 10, Pekanbaru',
                'shipping_method' => 'local',
                'payment_method' => 'manual_transfer',
                'save_profile' => '1',
            ])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertEquals(1200000.0, (float) $order->subtotal);
        $this->assertEquals(15000.0, (float) $order->shipping_cost);
        $this->assertEquals(120000.0, (float) $order->discount_amount);
        $this->assertEquals(1095000.0, (float) $order->total);
        $this->assertEquals('BUMALO10', $order->voucher_code);

        $product->refresh();
        $this->assertEquals(3, $product->stock);
        $this->assertEquals(3, $product->availableStockForSize('41'));
        $this->assertEquals(1, $voucher->fresh()->used_count);
        $this->assertEquals('08123456789', $customer->fresh()->phone);

        // Customer uploads manual transfer payment proof
        Storage::fake('local');
        $this->actingAs($customer)
            ->post(route('orders.payment-proof', $order), [
                'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertRedirect();

        $this->assertNotNull($order->fresh()->payment_proof);
        Storage::disk('local')->assertExists($order->fresh()->payment_proof);

        // Customer cancels pending order and stock is restored
        $this->actingAs($customer)
            ->post(route('orders.cancel', $order))
            ->assertRedirect();

        $this->assertEquals(0, $voucher->fresh()->used_count);
        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
        $this->assertEquals(5, $product->fresh()->availableStockForSize('41'));
    }

    public function test_customer_can_submit_review_with_verified_purchase_badge(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProductWithSizes(['name' => 'Adidas Light']);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'BM-TEST-001',
            'customer_name' => $customer->name,
            'phone' => '08123',
            'address' => 'Pekanbaru',
            'shipping_method' => 'pickup',
            'shipping_cost' => 0,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 500000,
            'total' => 500000,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'brand' => $product->brand,
            'size' => '40',
            'unit_price' => 500000,
            'quantity' => 1,
            'line_total' => 500000,
        ]);

        $this->actingAs($customer)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Sangat nyaman dipakai lari pagi!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'is_verified_purchase' => true,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Pembeli Terverifikasi')
            ->assertSee('Sangat nyaman dipakai lari pagi!');
    }

    public function test_customer_profile_contact_newsletter_and_admin_management(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'password' => 'oldpassword123']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($customer)
            ->patch(route('profile.update'), [
                'name' => 'Pelanggan Setia',
                'phone' => '0812999888',
                'address' => 'Jl. Riau, Pekanbaru',
            ])
            ->assertRedirect();

        $this->assertEquals('Pelanggan Setia', $customer->fresh()->name);

        $this->actingAs($customer)
            ->patch(route('profile.password'), [
                'current_password' => 'oldpassword123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newpassword123', $customer->fresh()->password));

        $this->post(route('contact.store'), [
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'subject' => 'Tanya ukuran 39',
            'message' => 'Apakah stok Adidas ukuran 39 tersedia di toko?',
        ])->assertRedirect();

        $this->post(route('newsletter.store'), [
            'email' => 'rina@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'rina@example.com']);
        $message = ContactMessage::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Tanya ukuran 39');

        $this->actingAs($admin)
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect();

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($admin)
            ->post(route('admin.vouchers.store'), [
                'code' => 'HEMAT20',
                'name' => 'Diskon 20%',
                'type' => 'percentage',
                'value' => 20,
                'min_purchase' => 200000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('vouchers', ['code' => 'HEMAT20', 'is_active' => true]);
    }

    public function test_authenticated_customer_and_admin_views_render_without_errors(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->createProductWithSizes(['name' => 'Puma Velocity']);
        $secondProduct = $this->createProductWithSizes(['name' => 'Mills Daily Runner']);
        HomeSlide::create(['product_id' => $product->id, 'sort_order' => 1, 'is_active' => true]);
        HomeSlide::create(['product_id' => $secondProduct->id, 'sort_order' => 2, 'is_active' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Produk pilihan Bumalo"', false)
            ->assertSee('data-slider-next', false)
            ->assertDontSee('data-slider-current', false)
            ->assertDontSee('data-slider-toggle', false);
        $this->get(route('products'))->assertOk();
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('cart.index'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('contact'))->assertOk();

        $this->actingAs($customer)->get(route('profile.edit'))->assertOk();
        $this->actingAs($customer)->get(route('wishlist.index'))->assertOk();
        $this->actingAs($customer)->get(route('orders.index'))->assertOk();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.home-slides.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.vouchers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk();
    }

    public function test_admin_login_hides_password_reset_and_reset_routes_return_404(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertDontSee('Lupa password?');

        $this->get('/admin/password/reset')->assertNotFound();
        $this->post('/admin/password/email')->assertNotFound();
        $this->get('/admin/password/reset/example-token')->assertNotFound();
        $this->post('/admin/password/reset')->assertNotFound();
    }

    public function test_product_seeder_keeps_at_least_100_products_when_run_repeatedly(): void
    {
        Product::factory()->count(12)->create();

        $this->seed(ProductSeeder::class);
        $this->assertDatabaseCount('products', 100);

        $this->seed(ProductSeeder::class);
        $this->assertDatabaseCount('products', 100);
    }
}
