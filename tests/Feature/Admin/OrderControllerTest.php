<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_tracking_details_and_customer_can_view_them(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder($customer);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), [
                'status' => 'shipped',
                'payment_status' => 'paid',
                'courier_name' => 'JNE',
                'tracking_number' => 'JNE123456',
                'tracking_url' => 'https://tracking.example.com/JNE123456',
            ]);

        $response->assertRedirectBack();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
            'courier_name' => 'JNE',
            'tracking_number' => 'JNE123456',
            'tracking_url' => 'https://tracking.example.com/JNE123456',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('JNE123456')
            ->assertSee('https://tracking.example.com/JNE123456');
    }

    public function test_tracking_url_must_use_https(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder(User::factory()->create(['role' => 'customer']));

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), [
                'status' => 'shipped',
                'payment_status' => 'pending',
                'tracking_url' => 'http://tracking.example.com/JNE123456',
            ]);

        $response->assertRedirectBackWithErrors(['tracking_url']);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending',
            'tracking_url' => null,
        ]);
    }

    public function test_customer_cannot_update_order_tracking_details(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $this->actingAs($customer)
            ->patch(route('admin.orders.status', $order), [
                'status' => 'shipped',
                'payment_status' => 'paid',
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_change_completed_order_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder(User::factory()->create(['role' => 'customer']));
        $order->update(['status' => 'completed', 'payment_status' => 'paid']);

        $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), [
                'status' => 'shipped',
                'payment_status' => 'paid',
                'courier_name' => 'JNE',
            ])
            ->assertRedirectBack()
            ->assertInvalid(['status' => 'Status tidak dapat diubah karena pesanan sudah selesai dan lunas.']);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
            'courier_name' => null,
        ]);
    }

    public function test_admin_cannot_change_payment_status_of_completed_paid_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder(User::factory()->create(['role' => 'customer']));
        $order->update(['status' => 'completed', 'payment_status' => 'paid']);

        $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), [
                'status' => 'completed',
                'payment_status' => 'refunded',
            ])
            ->assertRedirectBack()
            ->assertInvalid(['payment_status' => 'Status tidak dapat diubah karena pesanan sudah selesai dan lunas.']);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
    }

    public function test_admin_can_update_tracking_without_changing_completed_paid_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder(User::factory()->create(['role' => 'customer']));
        $order->update(['status' => 'completed', 'payment_status' => 'paid']);

        $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), [
                'status' => 'completed',
                'payment_status' => 'paid',
                'courier_name' => 'JNE',
                'tracking_number' => 'JNE123456',
                'tracking_url' => 'https://tracking.example.com/JNE123456',
            ])
            ->assertRedirectBack();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
            'courier_name' => 'JNE',
            'tracking_number' => 'JNE123456',
            'tracking_url' => 'https://tracking.example.com/JNE123456',
        ]);
    }

    public function test_admin_order_form_disables_status_fields_when_order_is_completed_and_paid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder(User::factory()->create(['role' => 'customer']));
        $order->update(['status' => 'completed', 'payment_status' => 'paid']);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Status pesanan dan pembayaran terkunci karena pesanan sudah selesai dan lunas.')
            ->assertSee('name="status" aria-label="Status pesanan '.$order->order_number.'" disabled', false)
            ->assertSee('name="payment_status" aria-label="Status pembayaran '.$order->order_number.'" disabled', false)
            ->assertSee('type="hidden" name="status" value="completed"', false)
            ->assertSee('type="hidden" name="payment_status" value="paid"', false);
    }

    public function test_dashboard_queues_filter_orders_by_the_required_action(): void
    {
        $transfer = $this->createOrder(User::factory()->create());
        $transfer->update(['payment_method' => 'manual_transfer', 'payment_proof' => 'payment-proofs/receipt.jpg']);
        $refund = $this->createOrder(User::factory()->create());
        $refund->update(['status' => 'cancelled', 'payment_status' => 'paid']);
        $return = $this->createOrder(User::factory()->create());
        $return->update(['status' => 'completed', 'payment_status' => 'paid', 'return_status' => 'Diajukan']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('proofCount', 1)->assertViewHas('refundCount', 1)->assertViewHas('returnCount', 1);
        foreach (['proof' => $transfer, 'refund' => $refund, 'return' => $return] as $queue => $order) {
            $this->get(route('admin.orders.index', ['queue' => $queue]))->assertOk()
                ->assertViewHas('orders', fn ($orders) => $orders->pluck('id')->all() === [$order->id]);
        }
    }

    private function createOrder(User $customer): Order
    {
        return Order::create([
            'user_id' => $customer->id,
            'order_number' => 'BM-'.str_pad((string) $customer->id, 8, '0', STR_PAD_LEFT),
            'customer_name' => $customer->name,
            'phone' => '08123456789',
            'address' => 'Pekanbaru',
            'shipping_method' => 'pickup',
            'shipping_cost' => 0,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'subtotal' => 500000,
            'total' => 500000,
        ]);
    }
}
