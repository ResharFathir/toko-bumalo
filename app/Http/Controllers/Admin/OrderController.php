<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'shipped', 'completed', 'cancelled'];

    public function index(Request $request, ShippingService $shippingService): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        if (! in_array($status, self::STATUSES, true)) {
            $status = null;
        }

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->with(['user', 'items'])
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('order_number', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
            'search' => $search,
            'shippingOptions' => $shippingService->options(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'payment_status' => ['required', 'in:pending,paid,refunded'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'tracking_url' => ['nullable', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            $newStatus = $data['status'];

            abort_if($lockedOrder->status === 'cancelled' && $newStatus !== 'cancelled', 422, 'Pesanan yang dibatalkan tidak dapat dibuka kembali.');

            if ($lockedOrder->status === 'completed' && $lockedOrder->payment_status === 'paid') {
                $errors = [];
                $message = 'Status tidak dapat diubah karena pesanan sudah selesai dan lunas.';

                if ($data['status'] !== $lockedOrder->status) {
                    $errors['status'] = $message;
                }

                if ($data['payment_status'] !== $lockedOrder->payment_status) {
                    $errors['payment_status'] = $message;
                }

                if ($errors !== []) {
                    throw ValidationException::withMessages($errors);
                }
            }

            if ($newStatus === 'cancelled' && $lockedOrder->status !== 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id === null) {
                        continue;
                    }

                    $product = Product::query()->lockForUpdate()->find($item->product_id);

                    if (! $product) {
                        continue;
                    }

                    $product->ensureSizeStocksExist();
                    $sizeStock = $product->sizeStocks()->where('size', $item->size)->first();

                    if (! $sizeStock) {
                        $sizeStock = $product->sizeStocks()->create(['size' => $item->size, 'stock' => 0]);
                        $sizes = $product->sizes ?? [];
                        $sizes[] = $item->size;
                        $product->sizes = array_values(array_unique($sizes));
                        $product->save();
                    }

                    $sizeStock->increment('stock', $item->quantity);
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'status' => $newStatus,
                'payment_status' => $data['payment_status'],
                'courier_name' => $data['courier_name'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'tracking_url' => $data['tracking_url'] ?? null,
            ]);
        });

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
