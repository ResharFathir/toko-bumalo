<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    private function availableSize(string $size): \Closure
    {
        return static function (Builder $query) use ($size): void {
            $query->where('stock', '>', 0)->where(function (Builder $sizes) use ($size): void {
                $sizes->whereHas('sizeStocks', fn ($row) => $row->where('size', $size)->where('stock', '>', 0))
                    ->orWhere(fn ($legacy) => $legacy->whereDoesntHave('sizeStocks')->where('sizes->0', $size));
            });
        };
    }

    public function suggestions(Request $request): JsonResponse
    {
        $q = trim($request->validate(['q' => 'required|string|min:2|max:120'])['q']);
        $results = Product::where('is_active', true)->where(function ($query) use ($q) {
            foreach (['name', 'brand', 'sport', 'color'] as $field) {
                $query->orWhere($field, 'like', "%{$q}%");
            }
            if (is_numeric($q)) {
                $query->orWhere($this->availableSize($q));
            }
        })->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')->orderBy('name')->limit(6)->get();

        return response()->json($results->map(fn (Product $product) => [
            'name' => $product->displayName(), 'url' => route('products.show', $product),
            'image' => $product->imageUrl(), 'price' => $product->sellingPrice(), 'stock' => $product->stock,
        ]));
    }

    public function brand(Request $request, string $brand): View|RedirectResponse
    {
        abort_unless(Product::where('is_active', true)->where('brand', $brand)->exists(), 404);
        $request->merge(['brand' => $brand]);

        return $this->index($request);
    }

    public function index(Request $request): View|RedirectResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'brand' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:20'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'discounted' => ['nullable', 'boolean'],
            'sport' => ['nullable', Rule::in(Product::SPORTS)],
            'flash' => 'nullable|boolean',
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,rating,bestseller'],
        ]);

        if (
            isset($filters['min_price'], $filters['max_price'])
            && (float) $filters['max_price'] < (float) $filters['min_price']
        ) {
            return back()
                ->withErrors(['max_price' => 'Harga maksimum harus sama atau lebih tinggi dari harga minimum.'])
                ->withInput();
        }

        $search = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $brand = $filters['brand'] ?? '';
        $size = trim($filters['size'] ?? '');
        $minPrice = $filters['min_price'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;
        $inStockOnly = $request->boolean('in_stock');
        $discountedOnly = $request->boolean('discounted');
        $sort = $filters['sort'] ?? 'latest';

        $sport = $filters['sport'] ?? '';
        $flash = $request->boolean('flash');
        $time = now()->toDateTimeString();
        $price = 'CASE WHEN '.Product::FLASH_SQL.' THEN flash_price ELSE price END';
        $query = Product::query()->select('products.*')
            ->when($sport !== '', fn ($q) => $q->where('sport', $sport))
            ->when($flash, fn ($q) => $q->whereRaw(Product::FLASH_SQL, [$time, $time]))
            ->where('is_active', true)
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%")
                        ->orWhere('sport', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    if (is_numeric($search)) {
                        $query->orWhere($this->availableSize($search));
                    }
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($brand !== '', fn ($query) => $query->where('brand', $brand))
            ->when($minPrice !== null, fn ($query) => $query->whereRaw($price.' >= CAST(? AS DECIMAL(12,2))', [$time, $time, $minPrice]))
            ->when($maxPrice !== null, fn ($query) => $query->whereRaw($price.' <= CAST(? AS DECIMAL(12,2))', [$time, $time, $maxPrice]))
            ->when($discountedOnly, fn ($query) => $query->where(fn ($q) => $q->whereColumn('compare_at_price', '>', 'price')->orWhereRaw(Product::FLASH_SQL, [$time, $time])))
            ->when($size !== '', fn ($query) => $query->where($this->availableSize($size)))
            ->when($inStockOnly, fn ($query) => $query->where('stock', '>', 0));

        match ($sort) {
            'price_asc' => $query->orderByRaw($price.' ASC', [$time, $time]),
            'price_desc' => $query->orderByRaw($price.' DESC', [$time, $time]),
            'bestseller' => $query->joinSub(Product::sales(), 'sales', 'sales.product_id', '=', 'products.id')->addSelect('sales.sold')->where('sales.sold', '>', 0)->orderByDesc('sales.sold'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count')->latest(),
            default => $query->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')->latest(),
        };

        $products = $query->orderByDesc('products.id')->paginate(12)->onEachSide(1)->withQueryString();

        $availableSizes = ProductSize::query()
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->where('stock', '>', 0)
            ->distinct()
            ->orderBy('size')
            ->pluck('size');

        $wishlistedIds = $request->user()
            ? $request->user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('bumalo.catalog', [
            'products' => $products,
            'search' => $search,
            'sport' => $sport, 'flash' => $flash, 'catalogCategories' => Product::where('is_active', true)->distinct()->orderBy('category')->pluck('category'),
            'category' => $category,
            'brand' => $brand,
            'size' => $size,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'inStockOnly' => $inStockOnly,
            'discountedOnly' => $discountedOnly,
            'sort' => $sort,
            'brands' => Product::query()->where('is_active', true)->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'availableSizes' => $availableSizes,
            'wishlistedIds' => $wishlistedIds,
        ]);
    }
}
