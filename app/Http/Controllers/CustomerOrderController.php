<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'customer', 403);

        $status = $request->query('status');
        $allowed = array_keys(Order::STATUS_LABELS);
        if (! in_array($status, $allowed, true)) {
            $status = null;
        }

        return view('bumalo.orders.index', [
            'orders' => $request->user()
                ->orders()
                ->with('items')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Request $request, Order $order, ShippingService $shippingService): View
    {
        abort_unless($request->user()?->role === 'customer' && $order->user_id === $request->user()->id, 404);

        return view('bumalo.orders.show', [
            'order' => $order->load('items'),
            'shippingLabel' => $shippingService->label($order->shipping_method),
        ]);
    }

    public function uploadPaymentProof(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()?->role === 'customer' && $order->user_id === $request->user()->id, 404);

        if ($order->payment_method !== 'manual_transfer' || $order->status === 'cancelled') {
            return back()->withErrors(['payment_proof' => 'Bukti transfer hanya dapat diunggah untuk pesanan transfer manual yang aktif.']);
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'payment_proof.required' => 'Pilih gambar bukti transfer terlebih dahulu.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        if ($order->payment_proof !== null && str_starts_with($order->payment_proof, 'payment-proofs/')) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update(['payment_proof' => $path]);

        return back()->with('status', 'Bukti transfer berhasil diunggah. Admin akan segera memverifikasi pembayaranmu.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()?->role === 'customer' && $order->user_id === $request->user()->id, 404);

        $cancelled = DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status !== 'pending') {
                return false;
            }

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

            $lockedOrder->update([
                'status' => 'cancelled',
                'payment_status' => $lockedOrder->payment_status === 'paid' ? 'refunded' : $lockedOrder->payment_status,
            ]);

            return true;
        });

        if (! $cancelled) {
            return back()->withErrors(['order' => 'Pesanan yang sudah diproses tidak dapat dibatalkan sendiri. Hubungi tim Bumalo.']);
        }

        return back()->with('status', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }
}
