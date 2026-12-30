<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\OperationsController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LocalStoreTest extends TestCase
{
    use RefreshDatabase;

    private function checkout(User $customer): Order
    {
        $p = Product::factory()->create(['sizes' => ['41'], 'stock' => 4, 'is_active' => true]);
        $this->actingAs($customer)->post(route('cart.items.store'), ['product_id' => $p->id, 'size' => '41', 'quantity' => 1])->assertSessionHasNoErrors();
        $this->get(route('checkout.create'))->assertOk();
        $this->post(route('checkout.store'), ['payment_method' => 'demo', 'shipping_method' => 'pickup', 'phone' => '08123456789', 'customer_name' => 'Andi', 'address' => 'Kampus'])->assertSessionHasNoErrors();

        return Order::firstOrFail();
    }

    public function test_demo_return_and_report(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $o = $this->checkout($customer);
        $this->get(route('orders.show', $o))->assertOk()->assertSee('Simulasikan');
        $this->post(route('member.action', $o), ['action' => 'simulate'])->assertRedirect();
        $this->actingAs($admin)->patch(route('admin.orders.status', $o), ['status' => 'shipped', 'payment_status' => 'paid'])->assertSessionHasNoErrors();
        $this->actingAs($customer)->post(route('member.action', $o), ['action' => 'receive'])->assertRedirect();
        $this->post(route('member.action', $o), ['action' => 'repeat'])->assertRedirect(route('cart.index'));
        $this->get(route('invoice', $o))->assertOk();
        $this->get(route('account'))->assertOk()->assertSee($o->order_number);
        $this->post(route('member.action', $o), ['action' => 'return', 'reason' => 'Ukuran'])->assertRedirect();
        $this->actingAs($admin)->get(route('admin.ops', 'laporan'))->assertOk()->assertSee($o->order_number);
        $this->get(route('admin.ops', ['page' => 'laporan', 'csv' => 1]))->assertDownload();
        $this->post(route('admin.resolve', $o), ['action' => 'accept'])->assertRedirect();
        $this->post(route('admin.resolve', $o), ['action' => 'accept'])->assertStatus(422);
        $this->assertSame(4, Product::first()->stock);
        $this->get(route('admin.ops', 'laporan'))->assertDontSee($o->order_number);
    }

    public function test_expiry_and_privacy(): void
    {
        $o = $this->checkout(User::factory()->create(['role' => 'customer']));
        $this->actingAs(User::factory()->create(['role' => 'customer']))->get(route('invoice', $o))->assertNotFound();
        $this->post(route('member.action', $o), ['action' => 'simulate'])->assertNotFound();
        $this->travel(25)->hours();
        $this->get('/')->assertOk();
        $this->get('/')->assertOk();
        $this->assertSame('cancelled', $o->fresh()->status);
        $this->assertSame(4, Product::first()->stock);
    }

    public function test_admin_and_customer_pages(): void
    {
        $this->get('/promo')->assertOk();
        $this->get('/bantuan')->assertOk();
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->post(route('address'), ['label' => 'Kos', 'recipient' => 'Andi', 'phone' => '0812', 'address' => 'Pekanbaru'])->assertRedirect();
        $this->get(route('account'))->assertSee('Kos');
        $this->get(route('admin.ops', 'laporan'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach (array_keys(OperationsController::PAGES) as $page) {
            $this->get(route('admin.ops', $page))->assertOk();
        }
        $this->post(route('admin.settings'), ['hours' => 5, 'bank' => 'Demo', 'local' => 9000, 'regular' => 19000])->assertSessionHasNoErrors();
        $this->post(route('admin.block', $customer))->assertRedirect();
        $this->actingAs($customer->fresh())->get(route('account'))->assertRedirect(route('login'));
    }

    public function test_recovery_code_is_for_one_customer_and_single_use(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($admin)->post(route('admin.recovery', $admin))->assertForbidden();
        $this->post(route('admin.recovery', $customer))->assertSessionHas('recovery_code');
        $data = ['token' => session('recovery_code'), 'email' => $customer->email, 'password' => 'demo-password-123', 'password_confirmation' => 'demo-password-123'];
        $this->post(route('logout'));
        $this->get(route('recovery'))->assertOk();
        $this->post(route('recovery.reset'), $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check($data['password'], $customer->fresh()->password));
        $this->post(route('recovery.reset'), $data)->assertSessionHasErrors('token');
    }

    public function test_price_quote_is_invalidated_when_shipping_changes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['sizes' => ['41'], 'stock' => 3, 'is_active' => true]);
        $this->actingAs($customer)->post(route('cart.items.store'), ['product_id' => $product->id, 'size' => '41', 'quantity' => 1]);
        $this->get(route('checkout.create'))->assertOk();
        DB::table('store_settings')->insert(['bank' => 'Test', 'regular' => 90000, 'local' => 15000, 'hours' => 24]);
        $this->post(route('checkout.store'), ['payment_method' => 'cod', 'shipping_method' => 'regular', 'phone' => '0812', 'customer_name' => 'Andi', 'address' => 'Pekanbaru'])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_member_can_track_restock_offline(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['is_active' => true, 'sizes' => ['40'], 'stock' => 0]);
        $product->sizeStocks()->create(['size' => '40', 'stock' => 0]);
        $this->actingAs($user)->post(route('stock-alerts.store', $product), ['email' => $user->email, 'size' => '40'])->assertSessionHasNoErrors();
        $this->get(route('account'))->assertSee('MENUNGGU STOK');
        $product->sizeStocks()->update(['stock' => 3]);
        $product->update(['stock' => 3]);
        $this->get(route('account'))->assertSee('TERSEDIA KEMBALI');
        $this->actingAs(User::factory()->create())->get(route('account'))->assertDontSee('TERSEDIA KEMBALI');
    }
}
