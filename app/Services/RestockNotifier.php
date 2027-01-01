<?php

namespace App\Services;

use App\Models\StockAlert;
use App\Notifications\SizeAvailable;
use Illuminate\Support\Facades\Notification;
use Throwable;

class RestockNotifier
{
    public function send(?int $productId = null): void
    {
        $alerts = StockAlert::query()->whereNull('notified_at')
            ->when($productId, fn ($q) => $q->where('product_id', $productId))
            ->whereHas('product', fn ($q) => $q->where('is_active', true)->whereHas('sizeStocks', fn ($s) => $s->whereColumn('product_sizes.size', 'stock_alerts.size')->where('stock', '>', 0)))
            ->with('product')->orderBy('id')->limit(50)->get();
        foreach ($alerts as $alert) {
            $same = StockAlert::where('product_id', $alert->product_id)->where('email', $alert->email)->where('size', $alert->size);
            $claimed = (clone $same)->whereNull('notified_at')->pluck('id');
            if ($claimed->isEmpty() || ! (clone $same)->whereIn('id', $claimed)->whereNull('notified_at')->update(['notified_at' => now()])) {
                continue;
            }
            try {
                Notification::route('mail', $alert->email)->notify(new SizeAvailable($alert->product, $alert->size));
            } catch (Throwable $error) {
                $same->whereIn('id', $claimed)->update(['notified_at' => null]);
                report($error);
            }
        }
    }
}
