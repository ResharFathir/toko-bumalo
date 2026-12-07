<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalRevenue = Order::query()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query): void {
                $query->where('payment_status', 'paid')
                    ->orWhere('status', 'completed');
            })
            ->sum('total');

        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'activeProductCount' => Product::where('is_active', true)->count(),
            'lowStockCount' => Product::where('stock', '<=', 5)->count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'pendingOrderCount' => Order::where('status', 'pending')->count(),
            'totalOrderCount' => Order::count(),
            'totalRevenue' => (float) $totalRevenue,
            'unreadMessageCount' => ContactMessage::where('is_read', false)->count(),
            'activeVoucherCount' => Voucher::where('is_active', true)->count(),
            'recentProducts' => Product::with('sizeStocks')->latest()->take(5)->get(),
            'recentOrders' => Order::with('items')->latest()->take(5)->get(),
        ]);
    }
}
