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
