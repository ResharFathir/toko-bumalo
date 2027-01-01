<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request, CartService $cartService, VoucherService $voucherService): View
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        $items = $cartService->items($cart);
        $subtotal = $cartService->subtotal($items);

        $voucherCode = $request->session()->get('applied_voucher');
        $voucherResult = $voucherService->resolve($voucherCode, $subtotal);

        if ($voucherCode !== null && $voucherResult['error'] !== null) {
            $request->session()->forget('applied_voucher');
        }

        return view('bumalo.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'cartQuantity' => $cartService->quantity($cart),
            'appliedVoucher' => $voucherResult['voucher'],
            'discount' => $voucherResult['discount'],
            'voucherWarning' => $voucherCode !== null ? $voucherResult['error'] : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $product = Product::query()
            ->with('sizeStocks')
            ->where('is_active', true)
            ->findOrFail($data['product_id']);
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        $productId = (string) $product->id;
        $size = $data['size'];

        if (! is_array($cart[$productId] ?? null)) {
            $cart[$productId] = [];
        }

        $currentQuantity = (int) ($cart[$productId][$size] ?? 0);
        $requestedQuantity = ($request->boolean('buy_now') ? 0 : $currentQuantity) + (int) $data['quantity'];
        $availableStock = $product->availableStockForSize($size);

        if ($availableStock < 1 || $requestedQuantity > $availableStock) {
            return back()->withInput()->withErrors([
                'cart' => $availableStock < 1
                    ? "Ukuran {$size} sedang habis."
                    : "Stok ukuran {$size} hanya tersedia {$availableStock} pasang.",
            ]);
        }

        if ($request->boolean('buy_now')) {
            $request->session()->put('direct_cart', [$productId => [$size => $requestedQuantity]]);
            $request->session()->forget('direct_snapshot');

            return redirect()->route('checkout.create', ['direct' => 1]);
        }

        $cart[$productId][$size] = $requestedQuantity;
        $request->session()->put('cart', $cart);
        $request->session()->forget('checkout_snapshot');

        return redirect()->route('cart.index')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $product = Product::query()
            ->with('sizeStocks')
            ->where('is_active', true)
            ->findOrFail($data['product_id']);
        $availableStock = $product->availableStockForSize($data['size']);

        if ($availableStock < (int) $data['quantity']) {
            return back()->withErrors([
                'cart' => "Stok ukuran {$data['size']} hanya tersedia {$availableStock} pasang.",
            ]);
        }

        $cart = $request->session()->get('cart', []);
        $productId = (string) $product->id;

        if (! is_array($cart) || ! isset($cart[$productId][$data['size']])) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Item keranjang tidak ditemukan.']);
        }

        $cart[$productId][$data['size']] = (int) $data['quantity'];
        $request->session()->put('cart', $cart);
        $request->session()->forget('checkout_snapshot');

        return redirect()->route('cart.index')->with('status', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', 'max:20'],
        ]);
        $cart = $request->session()->get('cart', []);
        $productId = (string) $data['product_id'];

        if (is_array($cart) && isset($cart[$productId]) && is_array($cart[$productId])) {
            unset($cart[$productId][$data['size']]);

            if ($cart[$productId] === []) {
                unset($cart[$productId]);
            }
        }

        $request->session()->put('cart', $cart);
        $request->session()->forget('checkout_snapshot');

        return redirect()->route('cart.index')->with('status', 'Produk dihapus dari keranjang.');
    }

    public function applyVoucher(Request $request, CartService $cartService, VoucherService $voucherService): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ], [
            'code.required' => 'Masukkan kode promo terlebih dahulu.',
        ]);

        $cart = $request->session()->get('cart', []);
        $items = $cartService->items(is_array($cart) ? $cart : []);
        $subtotal = $cartService->subtotal($items);

        $result = $voucherService->resolve($data['code'], $subtotal);

        if ($result['error'] !== null || $result['voucher'] === null) {
            return back()->withErrors(['voucher' => $result['error'] ?? 'Kode voucher tidak valid.'])->withInput();
        }

        $request->session()->put('applied_voucher', $result['voucher']->code);

        return back()->with('status', "Voucher {$result['voucher']->code} berhasil diterapkan!");
    }

    public function removeVoucher(Request $request): RedirectResponse
    {
        $request->session()->forget('applied_voucher');

        return back()->with('status', 'Voucher dihapus dari pesanan.');
    }
}
