<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockAlertControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_and_mark_restock_request_as_handled(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['name' => 'Bumalo Runner']);
        $stockAlert = $product->stockAlerts()->create([
            'size' => '40',
            'email' => 'buyer@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.stock-alerts.index'))
            ->assertOk()
            ->assertSee('buyer@example.com')
            ->assertSee($product->name);

        $response = $this->actingAs($admin)
            ->from(route('admin.stock-alerts.index'))
            ->patch(route('admin.stock-alerts.handle', $stockAlert));

        $response->assertRedirectBack();
        $this->assertDatabaseHas('stock_alerts', [
            'id' => $stockAlert->id,
            'handled_by' => $admin->id,
        ]);
        $this->assertNotNull($stockAlert->fresh()->handled_at);
    }

    public function test_customer_cannot_view_admin_restock_requests(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.stock-alerts.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_admin_restock_requests(): void
    {
        $this->get(route('admin.stock-alerts.index'))
            ->assertRedirectToRoute('login');
    }
}
