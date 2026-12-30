<?php

namespace App\Http\Middleware;

use App\Models\Order;
use App\Services\Store;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LocalStore
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->blocked) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Akun dinonaktifkan. Hubungi admin.']);
        }
        if ($request->user() || $request->routeIs('home', 'products*', 'cart.*')) {
            Store::expire();
            if ($request->route('order') instanceof Order) {
                $request->route('order')->refresh();
            }
        }

        return $next($request);
    }
}
