<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Store;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public static function methods(): array
    {
        $methods = ['cod'];
        if (config('services.store_demo') && ! app()->isProduction()) {
            $methods[] = 'demo';
        }
        if (in_array('demo', $methods, true) || ! str_contains(strtolower(Store::settings()->bank), 'demo')) {
            $methods[] = 'manual_transfer';
        }
        if (config('services.midtrans.key') && (! app()->isProduction() || config('services.midtrans.production'))) {
            $methods[] = 'midtrans';
        }

        return $methods;
    }

    private function client(): PendingRequest
    {
        abort_unless(in_array('midtrans', self::methods(), true), 404);

        return Http::acceptJson()->withBasicAuth(config('services.midtrans.key'), '')->connectTimeout(4)->timeout(10)->withoutRedirecting();
    }

    private function domain(): string
    {
        return config('services.midtrans.production') ? 'midtrans.com' : 'sandbox.midtrans.com';
    }

    public function start(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id && $order->payment_method === 'midtrans', 404);
        abort_unless($order->status === 'pending' && $order->payment_status === 'pending' && $order->due_at?->isFuture(), 422);
        $url = $order->payment_url;
        $origin = 'https://app.'.$this->domain();
        if (! $url) {
            try {
                $response = $this->client()->post($origin.'/snap/v1/transactions', [
                    'transaction_details' => ['order_id' => $order->order_number, 'gross_amount' => (int) $order->total],
                    'callbacks' => ['finish' => route('orders.show', $order)],
                    'expiry' => ['unit' => 'minutes', 'duration' => max(1, (int) now()->diffInMinutes($order->due_at))],
                ]);
                $url = $response->successful() ? $response->json('redirect_url') : null;
            } catch (ConnectionException) {
                $url = null;
            }
            if (! is_string($url) || ! str_starts_with($url, $origin.'/')) {
                return back()->withErrors(['payment' => 'Tautan pembayaran belum tersedia. Cek status sebelum mencoba lagi.']);
            }
            $order->update(['payment_url' => $url]);
        }
        abort_unless(str_starts_with($url, $origin.'/'), 422);

        return redirect()->away($url);
    }

    public function check(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id && $order->payment_method === 'midtrans', 404);

        return back()->with('status', $this->sync($order) ? 'Pembayaran dikonfirmasi.' : 'Belum ada konfirmasi pembayaran dari Midtrans.');
    }

    public function notification(Request $request): Response
    {
        $data = $request->validate(['order_id' => 'required|string|max:24']);
        $order = Order::where('payment_method', 'midtrans')->where('order_number', $data['order_id'])->firstOrFail();
        $this->sync($order, true);

        return response()->noContent();
    }

    private function sync(Order $order, bool $notification = false): bool
    {
        if ($order->payment_status !== 'pending') {
            return $order->payment_status === 'paid';
        }
        try {
            $response = $this->client()->get('https://api.'.$this->domain().'/v2/'.rawurlencode($order->order_number).'/status');
        } catch (ConnectionException) {
            abort_if($notification, 503);

            return false;
        }
        abort_if($notification && ! $response->successful(), 503);
        if (! $response->successful() || $response->json('order_id') !== $order->order_number
            || $response->json('currency') !== 'IDR' || ! is_numeric($response->json('gross_amount'))
            || (float) $response->json('gross_amount') !== (float) $order->total) {
            return false;
        }
        $status = $response->json('transaction_status');
        $paid = in_array($status, ['settlement', 'capture'], true) && $response->json('fraud_status', $status === 'settlement' ? 'accept' : null) === 'accept';

        return DB::transaction(function () use ($order, $paid, $status): bool {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->payment_status !== 'pending') {
                return $locked->payment_status === 'paid';
            }
            if ($paid) {
                $locked->update(['payment_status' => 'paid']);
                Store::log($locked->status === 'cancelled' ? 'Pembayaran setelah pembatalan. Perlu refund.' : 'Pembayaran Midtrans dikonfirmasi.', $locked);
            } elseif (in_array($status, ['cancel', 'expire'], true) && $locked->status === 'pending') {
                Store::release($locked);
                $locked->update(['status' => 'cancelled']);
                Store::log('Transaksi Midtrans berakhir. Stok dikembalikan.', $locked);
            }

            return $paid;
        });
    }
}
