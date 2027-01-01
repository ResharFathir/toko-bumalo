<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ShippingService;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'shipped', 'completed', 'cancelled'];

    public function index(Request $request, ShippingService $shippingService): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        if (! in_array($status, self::STATUSES, true)) {
            $status = null;
        }

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->with(['user', 'items'])
                ->when($request->query('queue') === 'proof', fn ($q) => $q->where('status', 'pending')->where('payment_status', 'pending')->whereNotNull('payment_proof'))
                ->when($request->query('queue') === 'return', fn ($q) => $q->where('return_status', 'Diajukan'))
                ->when($request->query('queue') === 'refund', fn ($q) => $q->where('status', 'cancelled')->where('payment_status', 'paid'))
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('order_number', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
            'search' => $search,
            'shippingOptions' => $shippingService->options(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'payment_status' => ['required', 'in:pending,paid,refunded'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'tracking_url' => ['nullable', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            $newStatus = $data['status'];

            abort_if($lockedOrder->status === 'cancelled' && $newStatus !== 'cancelled', 422, 'Pesanan yang dibatalkan tidak dapat dibuka kembali.');

            if ($lockedOrder->status === 'completed' && $lockedOrder->payment_status === 'paid') {
                $errors = [];
                $message = 'Status tidak dapat diubah karena pesanan sudah selesai dan lunas.';

                if ($data['status'] !== $lockedOrder->status) {
                    $errors['status'] = $message;
                }

                if ($data['payment_status'] !== $lockedOrder->payment_status) {
                    $errors['payment_status'] = $message;
                }

                if ($errors !== []) {
                    throw ValidationException::withMessages($errors);
                }
            }

            $payment = $data['payment_status'];
            $allowed = ['pending' => ['pending', 'confirmed', 'shipped', 'cancelled'], 'confirmed' => ['confirmed', 'shipped', 'completed', 'cancelled'], 'shipped' => ['shipped', 'completed'], 'completed' => ['completed'], 'cancelled' => []];
            if (! in_array($newStatus, $allowed[$lockedOrder->status], true)) {
                throw ValidationException::withMessages(['status' => 'Tahap pesanan tidak valid. Periksa urutan proses.']);
            }
            $unpaid = $lockedOrder->payment_status !== 'paid';
            $processing = ! in_array($newStatus, ['pending', 'cancelled'], true);
            $requiresProof = $lockedOrder->payment_method === 'manual_transfer';
            $invalidDemo = in_array($lockedOrder->payment_method, ['demo', 'midtrans'], true) && $unpaid && ($payment === 'paid' || $processing);
            $invalidTransfer = $requiresProof && (($payment === 'paid' && ! $lockedOrder->payment_proof && $unpaid) || ($processing && $payment !== 'paid'));
            $invalidRefund = $lockedOrder->payment_status === 'refunded' || $payment === 'refunded';
            if ($invalidDemo || $invalidTransfer || $invalidRefund || ((! $unpaid || $newStatus === 'completed') && $payment !== 'paid')) {
                throw ValidationException::withMessages(['payment_status' => 'Periksa bukti dan status pembayaran. Refund diproses terpisah setelah pembatalan.']);
            }
            if ($newStatus === 'cancelled') {
                Store::release($lockedOrder);
            }
            $lockedOrder->update([
                'status' => $newStatus,
                'payment_status' => $data['payment_status'],
                'courier_name' => $data['courier_name'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'tracking_url' => $data['tracking_url'] ?? null,
            ]);
            Store::log($lockedOrder->statusLabel().' • '.$lockedOrder->paymentStatusLabel().($lockedOrder->tracking_number ? ' • Resi '.$lockedOrder->tracking_number : ''), $lockedOrder);
        });

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
