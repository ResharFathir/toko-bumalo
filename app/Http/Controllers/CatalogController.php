<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'brand' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:20'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,rating'],
        ]);

        $search = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $brand = $filters['brand'] ?? '';
        $size = trim($filters['size'] ?? '');
        $inStockOnly = $request->boolean('in_stock');
        $sort = $filters['sort'] ?? 'latest';

        $query = Product::query()
            ->where('is_active', true)
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereJsonContains('sizes', $search)
                        ->orWhereHas('sizeStocks', fn ($sizeQuery) => $sizeQuery->where('size', 'like', "%{$search}%"));
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($brand !== '', fn ($query) => $query->where('brand', $brand))
            ->when($size !== '', function ($query) use ($size): void {
                $query->where(function ($subQuery) use ($size): void {
                    $subQuery->whereHas('sizeStocks', fn ($sizeQuery) => $sizeQuery->where('size', $size)->where('stock', '>', 0))
                        ->orWhereJsonContains('sizes', $size);
                });
            })
            ->when($inStockOnly, fn ($query) => $query->where('stock', '>', 0));

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count')->latest(),
            default => $query->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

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
            'category' => $category,
            'brand' => $brand,
            'size' => $size,
            'inStockOnly' => $inStockOnly,
            'sort' => $sort,
            'brands' => Product::query()->where('is_active', true)->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'availableSizes' => $availableSizes,
            'wishlistedIds' => $wishlistedIds,
        ]);
    }
}
