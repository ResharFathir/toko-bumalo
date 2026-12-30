<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    private int $orderSequence = 0;

    public function test_dashboard_chart_shows_confirmed_revenue_for_the_selected_period(): void
    {
        $this->travelTo(Carbon::parse('2026-12-08 12:00:00'));

        $customer = User::factory()->create(['role' => 'customer']);
        $this->createOrder($customer, '2026-12-07 10:00:00', 'confirmed', 'paid', 120000);
        $this->createOrder($customer, '2026-12-08 10:00:00', 'completed', 'pending', 30000);
        $this->createOrder($customer, '2026-12-08 10:50:00', 'completed', 'refunded', 78000);
        $this->createOrder($customer, '2026-12-08 11:00:00', 'pending', 'pending', 900000);
        $this->createOrder($customer, '2026-12-08 11:30:00', 'cancelled', 'paid', 500000);
        $this->createOrder($customer, '2026-12-01 10:00:00', 'confirmed', 'paid', 700000);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.dashboard', ['metric' => 'revenue', 'period' => '7']));

        $response->assertOk()
            ->assertSee('Garis')
            ->assertSee('Batang')
            ->assertSee('Pelanggan baru')
            ->assertViewHas('chartData', function (array $chartData): bool {
                $this->assertSame(
                    [0.0, 0.0, 0.0, 0.0, 0.0, 120000.0, 30000.0],
                    array_column($chartData, 'value'),
                );

                return true;
            });
    }

    public function test_dashboard_chart_groups_orders_weekly_within_custom_dates(): void
    {
        $this->travelTo(Carbon::parse('2026-12-08 12:00:00'));

        $customer = User::factory()->create(['role' => 'customer']);
        $this->createOrder($customer, '2026-09-12 10:00:00');
        $this->createOrder($customer, '2026-12-08 10:00:00');
        $this->createOrder($customer, '2026-11-01 10:00:00', 'cancelled');
        $this->createOrder($customer, '2026-09-09 10:00:00');

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.dashboard', [
                'metric' => 'orders',
                'period' => 'custom',
                'start_date' => '2026-09-10',
                'end_date' => '2026-12-08',
            ]));

        $response->assertOk()
            ->assertSee('Data mingguan')
            ->assertViewHas('chartData', function (array $chartData): bool {
                $this->assertCount(14, $chartData);
                $this->assertSame(1.0, $chartData[0]['value']);
                $this->assertSame(1.0, $chartData[13]['value']);
                $this->assertSame(2.0, array_sum(array_column($chartData, 'value')));

                return true;
            });
    }

    public function test_dashboard_chart_groups_new_customers_monthly(): void
    {
        $this->travelTo(Carbon::parse('2026-12-08 12:00:00'));

        User::factory()->create(['role' => 'customer', 'created_at' => '2026-12-08 09:00:00']);
        User::factory()->create(['role' => 'customer', 'created_at' => '2026-11-12 09:00:00']);
        User::factory()->create(['role' => 'customer', 'created_at' => '2025-12-08 09:00:00']);
        User::factory()->create(['role' => 'admin', 'created_at' => '2026-12-07 09:00:00']);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.dashboard', ['metric' => 'customers', 'period' => '365']));

        $response->assertOk()
            ->assertSee('Pelanggan baru')
            ->assertViewHas('chartData', function (array $chartData): bool {
                $this->assertCount(13, $chartData);
                $this->assertSame('12/2025', $chartData[0]['label']);
                $this->assertSame('12/2026', $chartData[12]['label']);
                $this->assertSame(2.0, array_sum(array_column($chartData, 'value')));

                return true;
            });
    }

    public function test_dashboard_rejects_invalid_chart_metric_and_date_range(): void
    {
        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->from(route('admin.dashboard'))
            ->get(route('admin.dashboard', [
                'metric' => 'profit',
                'period' => 'custom',
                'start_date' => '2026-12-08',
                'end_date' => '2026-12-01',
            ]));

        $response->assertRedirectBackWithErrors(['metric', 'end_date']);
    }

    private function createOrder(
        User $customer,
        string $createdAt,
        string $status = 'pending',
        string $paymentStatus = 'pending',
        float $total = 500000,
    ): Order {
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'BM-DASH-'.str_pad((string) ++$this->orderSequence, 8, '0', STR_PAD_LEFT),
            'customer_name' => $customer->name,
            'phone' => '08123456789',
            'address' => 'Pekanbaru',
            'shipping_method' => 'pickup',
            'payment_method' => 'cod',
            'payment_status' => $paymentStatus,
            'status' => $status,
            'subtotal' => $total,
            'total' => $total,
        ]);

        $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();

        return $order;
    }
}
