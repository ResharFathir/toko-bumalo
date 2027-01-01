<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockAlert;
use App\Models\User;
use App\Notifications\SizeAvailable;
use App\Services\RestockNotifier;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ShopExpansionTest extends TestCase
{
    use RefreshDatabase;

    private function shoe(array $fields = []): Product
    {
        $p = Product::factory()->create($fields + ['name' => 'Bumalo Sprint', 'brand' => 'Bumalo', 'sport' => 'Running', 'stock' => 4, 'price' => 300000, 'sizes' => ['40', '42'], 'compare_at_price' => null]);
        $p->sizeStocks()->createMany([['size' => '40', 'stock' => 4], ['size' => '42', 'stock' => 0]]);

        return $p;
    }

    private function buyer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function cart(Product $product, int $quantity = 1, bool $direct = false): void
    {
        $this->post(route('cart.items.store'), ['product_id' => $product->id, 'size' => '40', 'quantity' => $quantity, 'buy_now' => $direct])->assertSessionHasNoErrors();
        $this->get(route('checkout.create', ['direct' => (int) $direct]))->assertOk();
    }

    private function checkout(array $extra = []): TestResponse
    {
        return $this->post(route('checkout.store'), $extra + ['customer_name' => 'Tester', 'phone' => '08123456789', 'shipping_method' => 'pickup', 'payment_method' => 'cod']);
    }

    public function test_available_size_and_activity_filters_reject_sold_out_sizes_and_other_sports(): void
    {
        $product = $this->shoe();
        $this->shoe(['name' => 'Bumalo Street', 'sport' => 'Lifestyle']);
        $this->get(route('products', ['size' => 42, 'in_stock' => 1]))->assertOk()->assertDontSee($product->name);
        $this->get(route('products', ['size' => 40, 'sport' => 'Running']))->assertOk()->assertSee($product->name)->assertDontSee('Bumalo Street');
        $this->getJson(route('suggestions', ['q' => '42']))->assertOk()->assertJsonCount(0);
        $this->getJson(route('suggestions', ['q' => '40']))->assertOk()->assertJsonCount(2);
        $this->get(route('brand.show', 'Bumalo'))->assertOk()->assertSee('Bumalo Street');
        $this->getJson(route('products.preview', $product))->assertOk()->assertJsonPath('sizes', ['40']);
    }

    public function test_suggestions_and_quick_view_hide_inactive_products(): void
    {
        $hidden = $this->shoe(['is_active' => false, 'name' => 'Bumalo Hidden']);
        $this->shoe();
        $this->getJson(route('suggestions', ['q' => 'Bumalo']))->assertOk()->assertJsonCount(1)->assertJsonPath('0.name', 'Bumalo Sprint');
        $this->getJson(route('products.preview', $hidden))->assertNotFound();
    }

    public function test_direct_purchase_keeps_existing_cart_and_does_not_need_a_shipping_address(): void
    {
        $product = $this->shoe();
        $this->actingAs($this->buyer());
        $this->cart($product, 2);
        $this->cart($product, 1, true);
        $this->withSession(['direct_quote' => json_decode(json_encode(session('direct_quote')), true)]);
        $this->checkout(['direct' => 1])->assertSessionHasNoErrors()->assertSessionHas('cart', [$product->id => ['40' => 2]])->assertSessionMissing('direct_cart');
        $this->assertDatabaseHas('orders', ['total' => 300000, 'shipping_cost' => 0]);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_scheduled_price_applies_to_search_and_checkout_and_expired_quote_is_rejected(): void
    {
        $product = $this->shoe(['flash_price' => 200000, 'flash_start' => now()->subMinute(), 'flash_end' => now()->addMinute()]);
        $this->get(route('products', ['flash' => 1, 'max_price' => 210000]))->assertOk()->assertSee('Rp 200.000');
        $this->actingAs($this->buyer());
        $this->cart($product);
        $this->travel(2)->minutes();
        $this->checkout()->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(4, $product->fresh()->stock);
        $this->get(route('products', ['flash' => 1]))->assertDontSee($product->name);
    }

    public function test_postal_tariff_uses_longest_match_and_ignores_submitted_price(): void
    {
        $this->actingAs($this->admin())->post(route('admin.settings'), ['bank' => 'Toko', 'hours' => 12, 'local' => 10000, 'regular' => 42000, 'shipping_zones' => "2=30000\n28=25000\n281=21000"])->assertSessionHasNoErrors();
        $this->actingAs($this->buyer());
        $this->cart($this->shoe());
        $this->checkout(['shipping_method' => 'regular', 'address' => 'Jalan Satu', 'postal_code' => '28111', 'shipping_cost' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['total' => 321000, 'shipping_cost' => 21000]);
    }

    public function test_only_selected_return_units_restore_stock_and_reduce_bestsellers_and_revenue(): void
    {
        $p = $this->shoe();
        $buyer = $this->buyer();
        $this->actingAs($buyer);
        $this->cart($p, 3);
        $this->checkout()->assertSessionHasNoErrors();
        $order = Order::firstOrFail();
        $order->update(['status' => 'completed', 'payment_status' => 'paid']);
        $id = $order->items->first()->id;
        $data = ['action' => 'return', 'reason' => 'Ukuran tidak sesuai'];
        $this->post(route('member.action', $order), $data + ['quantities' => [$id => 4]])->assertSessionHasErrors('order');
        $this->post(route('member.action', $order), $data + ['quantities' => [$id => 1]])->assertSessionHasNoErrors();
        $this->actingAs($this->admin())->post(route('admin.resolve', $order), ['action' => 'accept'])->assertSessionHasNoErrors();
        $this->assertSame(2, $p->fresh()->stock);
        $this->assertSame(600000.0, $order->fresh()->netTotal());
        $this->get(route('admin.ops', 'laporan'))->assertOk()->assertSee('600.000');
        $this->get(route('products', ['sort' => 'bestseller']))->assertOk()->assertSee('2 pasang terjual');
        $this->get(route('home'))->assertOk()->assertSee('2 pasang terjual');
    }

    public function test_admin_can_link_color_variants_upload_gallery_and_schedule_sale(): void
    {
        Storage::fake('public');
        $a = $this->shoe(['variant_group' => 'SP', 'color' => 'Biru']);
        $data = ['variant_group' => 'SP', 'color' => 'Merah', 'brand' => 'Bumalo', 'sport' => 'Basket', 'category' => 'Pria', 'name' => 'Bumalo Sprint', 'price' => 400000, 'size_stocks' => [['size' => '42', 'stock' => 2]], 'flash_price' => 220000, 'flash_start' => now('Asia/Jakarta')->subHour()->format('Y-m-d\TH:i'), 'flash_end' => now('Asia/Jakarta')->addHour()->format('Y-m-d\TH:i'), 'gallery' => [UploadedFile::fake()->image('detail.jpg')], 'image' => UploadedFile::fake()->image('shoe.jpg')];
        $this->actingAs($this->admin())->post(route('admin.products.store'), $data)->assertSessionHasNoErrors();
        $b = Product::where('color', 'Merah')->firstOrFail();
        Storage::disk('public')->assertExists($b->gallery[0]);
        $this->get(route('products.show', $a))->assertOk()->assertSee(route('products.show', $b))->assertSee('Merah');
        $this->getJson(route('products.preview', $b))->assertJsonCount(2, 'photos')->assertJsonPath('price', 220000);
        $this->post(route('admin.products.store'), $data)->assertSessionHasErrors('color');
    }

    public function test_banner_schedule_and_internal_links_are_enforced(): void
    {
        Storage::fake('public');
        $data = ['label' => 'Lari Pagi', 'headline' => 'Mulai', 'second_line' => 'Berlari', 'button' => 'Lihat', 'position' => 0, 'active' => 1, 'starts_at' => now('Asia/Jakarta')->addDay()->format('Y-m-d\TH:i'), 'image' => UploadedFile::fake()->image('promo.jpg')];
        $this->actingAs($this->buyer())->post(route('admin.banners.save'), $data)->assertForbidden();
        $this->actingAs($this->admin())->post(route('admin.banners.save'), $data + ['target' => '//example.org'])->assertSessionHasErrors('target');
        $this->post(route('admin.banners.save'), $data + ['target' => '/products'])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Lari Pagi');
        $this->travel(2)->days();
        $this->get('/')->assertSee('Lari Pagi');
    }

    public function test_email_recovery_only_sends_a_reset_to_an_active_customer(): void
    {
        Notification::fake();
        $buyer = $this->buyer();
        $this->post(route('recovery.email'), ['email' => $buyer->email])->assertSessionHas('status');
        $this->post(route('recovery.email'), ['email' => $this->admin()->email])->assertSessionHas('status');
        Notification::assertSentTo($buyer, ResetPassword::class);
        Notification::assertCount(1);
        $this->get(route('password.reset', ['token' => 'demo', 'email' => $buyer->email]))->assertOk()->assertSee($buyer->email);
    }

    public function test_restock_notifies_the_matching_size_only_once(): void
    {
        Notification::fake();
        $p = $this->shoe();
        $alert = StockAlert::create(['email' => 'shop@example.org', 'product_id' => $p->id, 'size' => '42']);
        $this->actingAs($this->admin())->put(route('admin.products.update', $p), ['name' => $p->name, 'category' => 'Pria', 'brand' => 'Bumalo', 'price' => 300000, 'size_stocks' => [['size' => '42', 'stock' => 3]], 'is_active' => 1])->assertSessionHasNoErrors();
        app(RestockNotifier::class)->send();
        Notification::assertSentOnDemand(SizeAvailable::class);
        Notification::assertCount(1);
        $this->assertNotNull($alert->fresh()->notified_at);
    }

    public function test_payment_status_is_verified_with_midtrans_and_duplicates_are_safe(): void
    {
        config(['services.midtrans.key' => 'unit-test', 'services.midtrans.production' => false]);
        Http::preventStrayRequests();
        $this->actingAs($this->buyer());
        $this->cart($this->shoe());
        $this->checkout(['payment_method' => 'midtrans'])->assertSessionHasNoErrors();
        $order = Order::firstOrFail();
        $redirect = 'https://app.sandbox.midtrans.com/snap/v2/test';
        $data = ['order_id' => $order->order_number, 'currency' => 'IDR', 'transaction_status' => 'settlement', 'fraud_status' => 'accept'];
        Http::fake(['app.sandbox.midtrans.com/*' => Http::response(['redirect_url' => $redirect], 201), 'api.sandbox.midtrans.com/*' => Http::sequence()->push($data + ['gross_amount' => '1.00'])->push($data + ['gross_amount' => '300000.00'])]);
        $this->post(route('payments.start', $order))->assertRedirect($redirect);
        $this->postJson(route('payments.notification'), $data)->assertNoContent();
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->postJson(route('payments.notification'), $data)->assertNoContent();
        $this->postJson(route('payments.notification'), $data)->assertNoContent();
        $this->assertSame('paid', $order->fresh()->payment_status);
        Http::assertSentCount(3);
    }

    public function test_admin_can_assign_sports_to_selected_unclassified_skus_only(): void
    {
        $first = $this->shoe(['sport' => null, 'name' => 'Bumalo One']);
        $other = $this->shoe(['sport' => null, 'name' => 'Bumalo Two']);
        $known = $this->shoe();
        $data = ['sport' => 'Futsal', 'ids' => [$first->id, $known->id]];
        $this->actingAs($this->buyer())->post(route('admin.products.assign-sport'), $data)->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.products.index', ['needs_sport' => 1, 'q' => sprintf('BM-%05d', $first->id)]))
            ->assertOk()->assertSee('Bumalo One')->assertDontSee('Bumalo Two');
        $this->post(route('admin.products.assign-sport'), $data)->assertSessionHasNoErrors();
        $this->assertSame('Futsal', $first->fresh()->sport);
        $this->assertNull($other->fresh()->sport);
        $this->assertSame('Running', $known->fresh()->sport);
    }

    public function test_bulk_upload_matches_skus_and_never_overwrites_uploaded_photos(): void
    {
        Storage::fake('public');
        $a = $this->shoe();
        $b = $this->shoe(['image' => 'products/existing.jpg']);
        $this->actingAs($this->admin());
        $this->post(route('admin.products.photos'), ['photos' => [UploadedFile::fake()->image('BM-'.$a->id.'.png'), UploadedFile::fake()->image('BM-'.$b->id.'.jpg')]])->assertSessionHasErrors('photos');
        $this->assertSame('products/existing.jpg', $b->fresh()->image);
        $this->assertSame($a->image, $a->fresh()->image);
        $this->post(route('admin.products.photos'), ['photos' => [UploadedFile::fake()->image(sprintf('BM-%05d.png', $a->id))]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($a->fresh()->image);
    }
}
