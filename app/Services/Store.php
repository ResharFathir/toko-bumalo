<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;

class Store
{
    public static function settings(): object
    {
        return DB::table('store_settings')->first() ?? (object) ['bank' => 'Bank Demo • 000-000 • Bumalo.id', 'local' => 15000, 'regular' => 25000, 'hours' => 24];
    }

    public static function log(string $message, ?Order $order = null, ?string $actor = null): void
    {
        DB::table('store_events')->insert(['actor' => $actor ?? auth()->user()?->name ?? 'Sistem', 'message' => $message, 'user_id' => $order?->user_id, 'order_id' => $order?->id, 'created_at' => now()]);
    }

    // Caller holds the order lock inside the transaction.
    public static function release(Order $order, bool $return = false): void
    {
        $partial = $return && $order->items->sum('return_qty') > 0;
        foreach ($order->items as $item) {
            $quantity = $partial ? $item->return_qty : $item->quantity;
            if (! $quantity) {
                continue;
            }
            $product = Product::lockForUpdate()->find($item->product_id);
            if (! $product) {
                continue;
            }
            $product->ensureSizeStocksExist();
            $stock = $product->sizeStocks()->firstOrCreate(['size' => $item->size], ['stock' => 0]);
            if ($stock->wasRecentlyCreated) {
                $product->update(['sizes' => array_values(array_unique([...($product->sizes ?? []), $item->size]))]);
            }
            $stock->increment('stock', $quantity);
            $product->increment('stock', $quantity);
            DB::afterCommit(fn () => app(RestockNotifier::class)->send($product->id));
            self::log("Stok masuk • {$product->name} EU {$item->size} +{$quantity} • {$order->order_number}", null, 'Sistem');
        }
        if (! $return && $order->voucher_code) {
            Voucher::where('code', $order->voucher_code)->where('used_count', '>', 0)->decrement('used_count');
        }
    }

    public static function expire(): void
    {
        $due = Order::where('due_at', '<=', now())->where('status', 'pending')->whereIn('payment_method', ['manual_transfer', 'demo', 'midtrans'])->where('payment_status', 'pending')->whereNull('payment_proof');
        foreach ($due->pluck('id') as $id) {
            DB::transaction(function () use ($due, $id) {
                $order = (clone $due)->lockForUpdate()->find($id);
                if (! $order) {
                    return;
                }
                self::release($order);
                $order->update(['status' => 'cancelled']);
                self::log('Batas waktu transfer habis. Pesanan dibatalkan dan stok dikembalikan.', $order, 'Sistem');
            });
        }
    }
}
