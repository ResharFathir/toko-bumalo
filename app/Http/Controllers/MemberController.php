<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StockAlert;
use App\Models\Voucher;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberController extends Controller
{
    public function promo(): View
    {
        return view('bumalo.promo', ['vouchers' => Voucher::where('is_active', true)->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'))->get()]);
    }

    public function account(Request $request): View
    {
        $user = $request->user();

        return view('bumalo.account', [
            'alerts' => StockAlert::where('email', $user->email)
                ->whereHas('product', fn ($query) => $query->where('is_active', true))
                ->with('product.sizeStocks')->latest('id')->get()->unique(fn ($alert) => $alert->product_id.'-'.$alert->size),
            'addresses' => DB::table('addresses')->where('user_id', $user->id)->get(),
            'events' => DB::table('store_events')->join('orders', 'orders.id', '=', 'store_events.order_id')->where('store_events.user_id', $user->id)->select('store_events.*', 'orders.order_number')->latest('store_events.id')->paginate(10),
            'spent' => $user->orders()->where('status', 'completed')->where('payment_status', 'paid')->sum(DB::raw('total - '.Order::REFUND_SQL)),
        ]);
    }

    public function address(Request $request): RedirectResponse
    {
        $data = $request->validate(['label' => 'required|string|max:40', 'recipient' => 'required|string|max:120', 'phone' => 'required|string|max:25', 'address' => 'required|string|max:1200']);
        DB::table('addresses')->insert($data + ['user_id' => $request->user()->id]);

        return back()->with('status', 'Alamat disimpan.');
    }

    public function remove(Request $request, int $id): RedirectResponse
    {
        abort_unless(DB::table('addresses')->where('user_id', $request->user()->id)->where('id', $id)->delete(), 404);

        return back()->with('status', 'Alamat dihapus.');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $order->user_id, 404);
    }

    public function invoice(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);

        return view('bumalo.invoice', compact('order'));
    }

    public function proof(Request $request, Order $order): StreamedResponse
    {
        $this->authorizeOrder($request, $order);
        $path = $order->payment_proof;
        abort_unless($path && str_starts_with($path, 'payment-proofs/'), 404);
        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->response($path, null, ['Cache-Control' => 'private, no-store']);
    }

    public function action(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()->id === $order->user_id, 404);
        $data = $request->validate(['action' => 'required|in:repeat,return,receive,simulate', 'quantities' => 'sometimes|array', 'quantities.*' => 'integer|min:0', 'reason' => 'required_if:action,return|nullable|string|max:240']);
        if ($data['action'] === 'repeat') {
            $cart = $request->session()->get('cart', []);
            $added = 0;
            foreach ($order->items()->with('product.sizeStocks')->get() as $item) {
                $p = $item->product;
                if (! $p?->is_active) {
                    continue;
                }
                $qty = $cart[$p->id][$item->size] ?? 0;
                $extra = min($item->quantity, $p->availableStockForSize($item->size) - $qty, 99 - $qty);
                if ($extra > 0) {
                    $cart[$p->id][$item->size] = $qty + $extra;
                    $added += $extra;
                }
            }
            if (! $added) {
                return back()->withErrors(['order' => 'Ukuran tidak tersedia atau keranjang sudah penuh.']);
            }
            $request->session()->put('cart', $cart);
            $request->session()->forget('checkout_snapshot');

            return redirect()->route('cart.index')->with('status', "$added pasang ditambahkan sesuai stok saat ini.");
        }
        DB::transaction(function () use ($order, $data) {
            $o = Order::lockForUpdate()->findOrFail($order->id);
            if ($data['action'] === 'return') {
                abort_unless($o->status === 'completed' && $o->payment_status === 'paid' && ! $o->return_status, 422);
                $items = $o->items()->lockForUpdate()->get();
                $quantities = $data['quantities'] ?? $items->pluck('quantity', 'id')->all();
                if (array_diff(array_keys($quantities), $items->modelKeys()) || ! array_sum($quantities)) {
                    throw ValidationException::withMessages(['order' => 'Pilih barang yang akan dikembalikan.']);
                }
                $gross = 0;
                foreach ($items as $item) {
                    $qty = (int) ($quantities[$item->id] ?? 0);
                    if ($qty > $item->quantity) {
                        throw ValidationException::withMessages(['order' => 'Jumlah retur melebihi jumlah pembelian.']);
                    }
                    $item->update(['return_qty' => $qty]);
                    $gross += $qty * (float) $item->unit_price;
                }
                $full = array_sum($quantities) === $items->sum('quantity');
                $refund = $full ? $o->grandTotal() : round($gross * max(0, 1 - $o->discount_amount / max(1, (float) $o->subtotal)));
                $o->update(['return_amount' => $refund, 'return_status' => 'Diajukan', 'return_reason' => $data['reason']]);
                Store::log('Pengajuan retur diterima admin.', $o);
            } elseif ($data['action'] === 'simulate') {
                abort_unless(config('services.store_demo') && ! app()->isProduction() && $o->payment_method === 'demo' && $o->status === 'pending' && $o->payment_status === 'pending', 422);
                $o->update(['payment_status' => 'paid']);
                Store::log('Pembayaran simulasi berhasil. Tidak ada dana yang dipindahkan.', $o);
            } else {
                abort_unless($o->status === 'shipped' && $o->payment_status === 'paid', 422);
                $o->update(['status' => 'completed']);
                Store::log('Pesanan diterima pelanggan.', $o);
            }
        });

        return back()->with('status', 'Pesanan diperbarui.');
    }
}
