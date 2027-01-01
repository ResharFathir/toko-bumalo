<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductComparisonController extends Controller
{
    private const SESSION_KEY = 'comparison_product_ids';

    private const MAX_PRODUCTS = 4;

    public function index(Request $request): View
    {
        $rawProductIds = $request->session()->get(self::SESSION_KEY, []);
        $productIds = $this->productIds($request);
        $products = Product::query()
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->get()
            ->sortBy(fn (Product $product): int|false => array_search((int) $product->getKey(), $productIds, true))
            ->values();

        if ($products->modelKeys() !== $productIds || $rawProductIds !== $productIds) {
            $request->session()->put(self::SESSION_KEY, $products->modelKeys());
        }

        $stockBySize = $products->mapWithKeys(function (Product $product): array {
            $stocks = collect($product->sizeStockOptions())
                ->mapWithKeys(fn (array $sizeStock): array => [(string) $sizeStock['size'] => $sizeStock['stock']])
                ->all();

            return [(int) $product->getKey() => $stocks];
        });
        $sizeRows = $stockBySize
            ->flatMap(fn (array $stocks): array => array_keys($stocks))
            ->unique()
            ->sortBy(fn (string $size): float => (float) $size)
            ->values();
        $lowestPrice = $products->min(fn (Product $product): float => (float) $product->sellingPrice());

        return view('bumalo.comparison.index', [
            'products' => $products,
            'sizeRows' => $sizeRows,
            'stockBySize' => $stockBySize,
            'lowestPrice' => $lowestPrice,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $rawProductIds = $request->session()->get(self::SESSION_KEY, []);
        $storedProductIds = $this->productIds($request);
        $productIds = $this->activeProductIds($storedProductIds);

        if ($productIds !== $storedProductIds || $rawProductIds !== $storedProductIds) {
            $request->session()->put(self::SESSION_KEY, $productIds);
        }

        $productId = (int) $product->getKey();

        if (in_array($productId, $productIds, true)) {
            return back()->with('status', 'Produk tersebut sudah ada di daftar perbandingan.');
        }

        if (count($productIds) >= self::MAX_PRODUCTS) {
            return back()->with('error', 'Maksimal 4 produk dapat dibandingkan sekaligus.');
        }

        $productIds[] = $productId;
        $request->session()->put(self::SESSION_KEY, $productIds);

        return redirect()->route('comparison.index')->with('status', 'Produk berhasil ditambahkan ke perbandingan.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $productIds = array_values(array_diff($this->productIds($request), [(int) $product->getKey()]));
        $request->session()->put(self::SESSION_KEY, $productIds);

        return redirect()->route('comparison.index')->with('status', 'Produk dihapus dari perbandingan.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('comparison.index')->with('status', 'Daftar perbandingan berhasil dikosongkan.');
    }

    /**
     * @return list<int>
     */
    private function productIds(Request $request): array
    {
        $productIds = $request->session()->get(self::SESSION_KEY, []);

        if (! is_array($productIds)) {
            return [];
        }

        $productIds = array_values(array_filter(
            $productIds,
            fn (mixed $productId): bool => (is_int($productId) || is_string($productId))
                && ctype_digit((string) $productId),
        ));

        return array_slice(
            array_values(array_unique(array_filter(
                array_map('intval', $productIds),
                fn (int $productId): bool => $productId > 0,
            ))),
            0,
            self::MAX_PRODUCTS,
        );
    }

    /**
     * @param  list<int>  $productIds
     * @return list<int>
     */
    private function activeProductIds(array $productIds): array
    {
        if ($productIds === []) {
            return [];
        }

        $activeProductIds = Product::query()
            ->whereKey($productIds)
            ->where('is_active', true)
            ->pluck('id')
            ->map(fn (int|string $productId): int => (int) $productId)
            ->all();

        return array_values(array_filter(
            $productIds,
            fn (int $productId): bool => in_array($productId, $activeProductIds, true),
        ));
    }
}
