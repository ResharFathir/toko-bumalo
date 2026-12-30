<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();

        View::composer('bumalo.layouts.app', function ($view): void {
            $wishlistCount = Auth::check()
                ? Auth::user()->wishlists()->whereHas('product', fn ($q) => $q->where('is_active', true))->count()
                : 0;

            $view->with('wishlistCount', $wishlistCount);
            $view->with('storeCategories', Product::where('is_active', true)->distinct()->orderBy('category')->pluck('category'));
        });
    }
}
