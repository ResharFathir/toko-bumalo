<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(): View
    {
        return view('admin.vouchers.index', [
            'vouchers' => Voucher::query()->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('vouchers', 'code')],
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:1', 'max:100000000'],
            'min_purchase' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'max_discount' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at' => ['nullable', 'date'],
        ]);

        if ($data['type'] === 'percentage' && (float) $data['value'] > 100) {
            return back()->withErrors(['value' => 'Diskon persentase tidak boleh lebih dari 100%.'])->withInput();
        }

        Voucher::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'value' => $data['value'],
            'min_purchase' => $data['min_purchase'] ?? 0,
            'max_discount' => ($data['max_discount'] ?? null) ?: null,
            'usage_limit' => ($data['usage_limit'] ?? null) ?: null,
            'expires_at' => ($data['expires_at'] ?? null) ?: null,
            'is_active' => true,
        ]);

        return back()->with('status', "Voucher {$data['code']} berhasil ditambahkan.");
    }

    public function toggle(Voucher $voucher): RedirectResponse
    {
        $voucher->update(['is_active' => ! $voucher->is_active]);

        return back()->with('status', "Status voucher {$voucher->code} diperbarui.");
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        $code = $voucher->code;
        $voucher->delete();

        return back()->with('status', "Voucher {$code} berhasil dihapus.");
    }
}
