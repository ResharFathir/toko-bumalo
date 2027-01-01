<?php

namespace App\Http\Controllers;

use App\Models\HomeSlide;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $homeSlides = HomeSlide::query()
            ->where('is_active', true)
            ->whereHas('product', fn ($query) => $query->where('is_active', true))
            ->with('product')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->with('sizeStocks')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')
            ->latest()
            ->take(8)
            ->get();

        $campaigns = DB::table('banners')->where('active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->orderBy('position')->orderBy('id')->get();

        $selection = Product::where('is_active', true)->where('stock', '>', 0)->with('sizeStocks')->limit(4);
        $best = (clone $selection)->joinSub(Product::sales(), 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*', 'sales.sold')->where('sales.sold', '>', 0)->orderByDesc('sales.sold')->orderBy('products.id')->get();
        $deals = (clone $selection)->whereRaw(Product::FLASH_SQL, [now(), now()])->orderBy('flash_end')->get();

        $brands = Product::query()
            ->where('is_active', true)
            ->whereNotNull('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $activeVoucher = Voucher::query()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($query): void {
                $query->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderBy('id')
            ->first();

        $wishlistedIds = $request->user()
            ? $request->user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('bumalo.index', [
            'recent' => Product::whereIn('id', $request->session()->get('recent', []))->where('is_active', true)->get()->sortBy(fn ($p) => array_search($p->id, $request->session()->get('recent', [])))->take(4),
            'homeSlides' => $homeSlides,
            'featuredProducts' => $featuredProducts,
            'campaigns' => $campaigns, 'best' => $best, 'deals' => $deals,
            'sports' => Product::where('is_active', true)->whereNotNull('sport')->distinct()->pluck('sport')->all(),
            'brands' => $brands,
            'activeVoucher' => $activeVoucher,
            'wishlistedIds' => $wishlistedIds,
        ]);
    }
}
