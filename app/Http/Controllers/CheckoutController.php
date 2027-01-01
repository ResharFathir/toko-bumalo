<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\ShippingService;
use App\Services\Store;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(
        Request $request,
        CartService $cartService,
        ShippingService $shippingService,
        VoucherService $voucherService,
    ): View|RedirectResponse {
        abort_unless($request->user()?->role === 'customer', 403);

        $direct = $request->boolean('direct');
        $cart = $request->session()->get($direct ? 'direct_cart' : 'cart', []);
        $cart = is_array($cart) ? $cart : [];
        $items = $cartService->items($cart);

        if ($items === []) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        if (collect($items)->contains(fn (array $item): bool => ! $item['available'])) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Periksa stok pada keranjang sebelum checkout.']);
        }

        $checkoutSnapshot = [];
        foreach ($items as $item) {
            $checkoutSnapshot[$item['product']->id][$item['size']] = [
                'quantity' => $item['quantity'],
                'unit_price' => (string) $item['product']->sellingPrice(),
            ];
        }
        $request->session()->put($direct ? 'direct_snapshot' : 'checkout_snapshot', $checkoutSnapshot);

        $subtotal = $cartService->subtotal($items);
        $voucherCode = $direct ? null : $request->session()->get('applied_voucher');
        $voucherResult = $voucherService->resolve($voucherCode, $subtotal);

        if ($voucherCode !== null && $voucherResult['error'] !== null) {
            $request->session()->forget('applied_voucher');
        }

        $request->session()->put($direct ? 'direct_quote' : 'quote', [$voucherResult['voucher']?->code, (string) $voucherResult['discount'], $shippingService->quote()]);

        return view('bumalo.checkout', [
            'methods' => PaymentController::methods(), 'direct' => $direct, 'items' => $items,
            'subtotal' => $subtotal,
            'customer' => $request->user(),
            'addresses' => DB::table('addresses')->where('user_id', $request->user()->id)->get(),
            'bank' => Store::settings()->bank,
            'shippingOptions' => $shippingService->options(),
            'appliedVoucher' => $voucherResult['voucher'],
            'discount' => $voucherResult['discount'],
        ]);
    }

    public function store(Request $request, ShippingService $shippingService): RedirectResponse
    {
        abort_unless($request->user()?->role === 'customer', 403);

        $shippingKeys = implode(',', array_keys($shippingService->options()));
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['exclude_if:shipping_method,pickup', 'required', 'string', 'max:1200'],
            'postal_code' => ['nullable', 'digits:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'shipping_method' => ['required', "in:{$shippingKeys}"],
            'payment_method' => ['required', Rule::in(PaymentController::methods())],
            'save_profile' => ['nullable', 'boolean'],
        ]);

        $direct = $request->boolean('direct');
        $cart = $request->session()->get($direct ? 'direct_cart' : 'cart', []);
        $cart = is_array($cart) ? $cart : [];
        $items = app(CartService::class)->items($cart);
        $checkoutSnapshot = $request->session()->get($direct ? 'direct_snapshot' : 'checkout_snapshot', []);
        $appliedVoucherCode = $direct ? null : $request->session()->get('applied_voucher');

        if ($items === []) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $order = DB::transaction(function () use ($direct, $request, $data, $cart, $checkoutSnapshot, $shippingService, $appliedVoucherCode): Order {
            if (($request->session()->get($direct ? 'direct_quote' : 'quote')[2] ?? null) !== $shippingService->quote()) {
                throw ValidationException::withMessages(['cart' => 'Tarif berubah. Periksa kembali checkout.']);
            }
            $method = $data['shipping_method'];
            $postal = $data['postal_code'] ?? '';
            if ($method === 'regular' && ! $postal) {
                throw ValidationException::withMessages(['postal_code' => 'Masukkan kode pos tujuan pengiriman reguler.']);
            }
            if ($method === 'local' && ! str_contains(strtolower($data['address']), 'pekanbaru')) {
                throw ValidationException::withMessages(['address' => 'Kurir lokal hanya untuk alamat di Pekanbaru. Cantumkan nama kota.']);
            }
            $shippingCost = $shippingService->cost($method, $postal);
            $settings = Store::settings();
            $order = Order::create([
                'bank_details' => $settings->bank,
                'due_at' => $data['payment_method'] !== 'cod' ? now()->addHours($settings->hours) : null,
                'user_id' => $request->user()->id,
                'order_number' => 'BM-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $method === 'pickup' ? 'Ambil di toko · Jl. Durian, Pekanbaru' : $data['address'].($method === 'regular' ? ' · '.$postal : ''),
                'notes' => $data['notes'] ?? null,
                'shipping_method' => $data['shipping_method'],
                'shipping_cost' => $shippingCost,
                'voucher_code' => null,
                'discount_amount' => 0,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'subtotal' => 0,
                'total' => 0,
            ]);
            $subtotal = 0;

            foreach ($cart as $productId => $sizes) {
                if (! is_array($sizes)) {
                    continue;
                }

                foreach ($sizes as $size => $quantity) {
                    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                    if ((! is_string($size) && ! is_int($size)) || $quantity === false || $quantity < 1) {
                        continue;
                    }

                    $size = (string) $size;

                    $product = Product::query()
                        ->where('is_active', true)
                        ->whereKey((int) $productId)
                        ->lockForUpdate()
                        ->first();

                    if (! $product) {
                        throw ValidationException::withMessages(['cart' => 'Salah satu produk tidak lagi tersedia.']);
                    }

                    $unitPrice = $product->sellingPrice();
                    $snapshot = $checkoutSnapshot[$productId][$size] ?? null;
                    if (! is_array($snapshot) || (int) ($snapshot['quantity'] ?? 0) !== $quantity || ($snapshot['unit_price'] ?? null) !== (string) $unitPrice) {
                        throw ValidationException::withMessages(['cart' => 'Harga atau jumlah produk berubah. Periksa kembali checkout sebelum membuat pesanan.']);
                    }

                    $product->load('sizeStocks');
                    $product->ensureSizeStocksExist();
                    $sizeStock = $product->sizeStocks()
                        ->where('size', $size)
                        ->lockForUpdate()
                        ->first();

                    if (! $sizeStock || $sizeStock->stock < $quantity || $product->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok {$product->name} ukuran {$size} berubah. Periksa kembali keranjang.",
                        ]);
                    }

                    $sizeStock->decrement('stock', $quantity);
                    $product->decrement('stock', $quantity);
                    Store::log("Stok keluar • {$product->name} EU {$size} −{$quantity} • {$order->order_number}");
                    $lineTotal = round((float) $unitPrice * $quantity, 2);
                    $subtotal += $lineTotal;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->displayName(),
                        'brand' => $product->brand,
                        'size' => $size,
                        'unit_price' => $unitPrice,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal,
                    ]);
                }
            }

            $discountAmount = 0.0;
            $voucherCode = null;

            if (is_string($appliedVoucherCode) && $appliedVoucherCode !== '') {
                $voucher = Voucher::query()
                    ->where('code', $appliedVoucherCode)
                    ->lockForUpdate()
                    ->first();

                if ($voucher && $voucher->isCurrentlyUsable($subtotal)) {
                    $discountAmount = $voucher->calculateDiscount($subtotal);
                    $voucherCode = $voucher->code;
                    $voucher->increment('used_count');
                }
            }

            if ($appliedVoucherCode !== $voucherCode || $request->session()->get($direct ? 'direct_quote' : 'quote') !== [$voucherCode, (string) $discountAmount, $shippingService->quote()]) {
                throw ValidationException::withMessages(['cart' => 'Diskon atau ongkir berubah. Periksa kembali total pesanan.']);
            }
            $total = max(0.0, round($subtotal + $shippingCost - $discountAmount, 2));

            if ($data['payment_method'] === 'midtrans' && ($total < 1 || floor($total) !== $total)) {
                throw ValidationException::withMessages(['payment_method' => 'Pilih COD untuk nominal ini.']);
            }
            $order->update([
                'subtotal' => $subtotal,
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'total' => $total,
            ]);

            $user = $request->user();
            if ($method !== 'pickup' && $request->boolean('save_profile')) {
                $user->update(['phone' => $data['phone'], 'address' => $data['address']]);
            }
            Store::log('Pesanan dibuat. Stok sudah dialokasikan.', $order);

            return $order;
        });

        $request->session()->forget($direct ? ['direct_cart', 'direct_snapshot', 'direct_quote'] : ['cart', 'checkout_snapshot', 'applied_voucher', 'quote']);

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan berhasil dibuat! Simpan nomor pesananmu untuk memantau proses pengiriman.');
    }
}
