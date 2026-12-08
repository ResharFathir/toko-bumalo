<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockAlertController extends Controller
{
    public function index(): View
    {
        return view('admin.stock-alerts.index', [
            'stockAlerts' => StockAlert::query()
                ->with(['product', 'handledBy'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function handle(Request $request, StockAlert $stockAlert): RedirectResponse
    {
        if ($stockAlert->handled_at === null) {
            $stockAlert->update([
                'handled_by' => $request->user()->id,
                'handled_at' => now(),
            ]);
        }

        return back()->with('status', 'Permintaan stok ditandai sudah ditindaklanjuti.');
    }
}
