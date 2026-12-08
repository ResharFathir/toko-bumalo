<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockAlertControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_request_restock_notification_for_an_out_of_stock_size(): void
    {
        $product = $this->createProductWithSizeStock('40', 0);

        $response = $this->from(route('products.show', $product))
            ->post(route('stock-alerts.store', $product), [
                'size' => '40',
                'email' => 'buyer@example.com',
            ]);

        $response->assertRedirectBack()
            ->assertSessionHas('status', 'Permintaan pemberitahuan stok berhasil dikirim ke admin.');
        $this->assertDatabaseHas('stock_alerts', [
            'product_id' => $product->id,
            'size' => '40',
            'email' => 'buyer@example.com',
            'handled_at' => null,
        ]);
    }

    public function test_request_is_rejected_when_size_does_not_belong_to_product(): void
    {
        $product = $this->createProductWithSizeStock('40', 0);

        $response = $this->from(route('products.show', $product))
            ->post(route('stock-alerts.store', $product), [
                'size' => '44',
                'email' => 'buyer@example.com',
            ]);

        $response->assertRedirectBackWithErrors([
            'size' => 'Pilih ukuran yang tersedia pada produk ini.',
        ]);
        $this->assertDatabaseMissing('stock_alerts', ['product_id' => $product->id]);
    }

    public function test_request_is_rejected_when_size_is_already_available(): void
    {
        $product = $this->createProductWithSizeStock('40', 2);

        $response = $this->from(route('products.show', $product))
            ->post(route('stock-alerts.store', $product), [
                'size' => '40',
                'email' => 'buyer@example.com',
            ]);

        $response->assertRedirectBackWithErrors([
            'size' => 'Ukuran ini sudah tersedia, silakan pesan langsung.',
        ]);
        $this->assertDatabaseMissing('stock_alerts', ['product_id' => $product->id]);
    }

    public function test_request_is_rejected_when_email_is_invalid(): void
    {
        $product = $this->createProductWithSizeStock('40', 0);

        $response = $this->from(route('products.show', $product))
            ->post(route('stock-alerts.store', $product), [
                'size' => '40',
                'email' => 'bukan-email',
            ]);

        $response->assertRedirectBackWithErrors(['email']);
        $this->assertDatabaseMissing('stock_alerts', ['product_id' => $product->id]);
    }

    private function createProductWithSizeStock(string $size, int $stock): Product
    {
        $product = Product::factory()->create([
            'stock' => $stock,
            'sizes' => [$size],
            'is_active' => true,
        ]);
        $product->sizeStocks()->create(['size' => $size, 'stock' => $stock]);

        return $product;
    }
}
