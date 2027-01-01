<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    public function preview(Product $product): JsonResponse
    {
        abort_unless($product->is_active, 404);

        return response()->json([
            'name' => $product->displayName(), 'photos' => $product->galleryUrls(),
            'price' => $product->sellingPrice(), 'description' => str($product->description)->limit(230)->toString(),
            'sizes' => $product->availableSizes(), 'url' => route('products.show', $product),
            'sport' => $product->sport, 'brand' => $product->brand,
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $request->session()->put('recent', collect($request->session()->get('recent', []))->prepend($product->id)->unique()->take(8)->values()->all());
        $product->load(['sizeStocks', 'reviews' => fn ($query) => $query->with('user')->latest()]);

        $reviews = $product->reviews;
        $reviewCount = $reviews->count();
        $averageRating = $reviewCount > 0 ? round((float) $reviews->avg('rating'), 1) : 0.0;

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($product->id)
            ->where(function ($query) use ($product): void {
                $query->where('category', $product->category)
                    ->orWhere('brand', $product->brand);
            })
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$product->category])
            ->latest()
            ->take(4)
            ->get();

        $user = $request->user();
        $isWishlisted = $user ? $user->hasWishlisted($product->id) : false;
        $userReview = $user ? $reviews->firstWhere('user_id', $user->id) : null;
        $hasPurchased = $user
            ? OrderItem::query()
                ->where('product_id', $product->id)
                ->whereHas('order', fn ($query) => $query->where('user_id', $user->id)->where('status', 'completed')->where('payment_status', 'paid'))
                ->exists()
            : false;

        $wishlistedIds = $user ? $user->wishlists()->pluck('product_id')->all() : [];

        return view('bumalo.product-detail', [
            'variants' => $product->variant_group ? Product::where('is_active', true)->where('brand', $product->brand)->where('variant_group', $product->variant_group)->orderBy('color')->get() : collect(),
            'product' => $product,
            'sizeOptions' => $product->sizeStockOptions(),
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'averageRating' => $averageRating,
            'relatedProducts' => $relatedProducts,
            'isWishlisted' => $isWishlisted,
            'userReview' => $userReview,
            'hasPurchased' => $hasPurchased,
            'wishlistedIds' => $wishlistedIds,
        ]);
    }
}
