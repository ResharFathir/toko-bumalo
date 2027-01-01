<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $sizeExists = collect($product->sizeStockOptions())
            ->contains(fn (array $option): bool => $option['size'] === $data['size']);

        if (! $sizeExists) {
            return back()->withErrors(['size' => 'Pilih ukuran yang tersedia pada produk ini.'])->withInput();
        }

        if ($product->availableStockForSize($data['size']) > 0) {
            return back()->withErrors(['size' => 'Ukuran ini sudah tersedia, silakan pesan langsung.'])->withInput();
        }

        $product->stockAlerts()->firstOrCreate([
            'notified_at' => null,
            'size' => $data['size'],
            'email' => $data['email'],
        ]);

        return back()->with('status', 'Permintaan pemberitahuan stok berhasil dikirim ke admin.');
    }
}
