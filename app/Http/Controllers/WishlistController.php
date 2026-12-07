<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('wishlists', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->get();

        return view('bumalo.wishlist', [
            'products' => $products,
            'wishlistedIds' => $products->pluck('id')->all(),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_unless($product->is_active, 404);

        $userId = $request->user()->id;
        $existing = Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
            $message = "{$product->name} dihapus dari favorit.";
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $product->id,
            ]);
            $wishlisted = true;
            $message = "{$product->name} ditambahkan ke favorit.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => $wishlisted,
                'count' => Wishlist::where('user_id', $userId)->count(),
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
