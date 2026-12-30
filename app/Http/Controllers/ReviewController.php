<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih bintang ulasan terlebih dahulu.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
        ]);

        $user = $request->user();
        $isVerifiedPurchase = OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', fn ($query) => $query->where('user_id', $user->id)->where('status', 'completed')->where('payment_status', 'paid'))
            ->exists();

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $user->id],
            [
                'rating' => (int) $data['rating'],
                'comment' => ($data['comment'] ?? null) ? trim($data['comment']) : null,
                'is_verified_purchase' => $isVerifiedPurchase,
            ],
        );

        return back()->with('status', 'Terima kasih! Ulasanmu untuk produk ini telah disimpan.');
    }
}
