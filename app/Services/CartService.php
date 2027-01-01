<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    /**
     * @param  array<int|string, array<string, int|string>>  $cart
     * @return array<int, array{product: Product, size: string, quantity: int, stock: int, line_total: float, available: bool}>
     */
    public function items(array $cart): array
    {
        $productIds = array_map('intval', array_keys($cart));

        if ($productIds === []) {
            return [];
        }

        $products = Product::query()
            ->with('sizeStocks')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');
        $items = [];

        foreach ($cart as $productId => $sizes) {
            if (! is_array($sizes)) {
                continue;
            }

            $product = $products->get((int) $productId);

            if (! $product) {
                continue;
            }

            foreach ($sizes as $size => $quantity) {
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                if ((! is_string($size) && ! is_int($size)) || $quantity === false || $quantity < 1) {
                    continue;
                }

                $size = (string) $size;

                $stock = $product->availableStockForSize($size);
                $items[] = [
                    'product' => $product,
                    'size' => $size,
                    'quantity' => $quantity,
                    'stock' => $stock,
                    'line_total' => round((float) $product->sellingPrice() * $quantity, 2),
                    'available' => $product->is_active && $stock >= $quantity,
                ];
            }
        }

        return $items;
    }

    /**
     * @param  array<int, array{line_total: float}>  $items
     */
    public function subtotal(array $items): float
    {
        return array_sum(array_column($items, 'line_total'));
    }

    /**
     * @param  array<int|string, array<string, int|string>>  $cart
     */
    public function quantity(array $cart): int
    {
        $quantity = 0;

        foreach ($cart as $sizes) {
            if (is_array($sizes)) {
                $quantity += array_sum(array_map('intval', $sizes));
            }
        }

        return $quantity;
    }
}
