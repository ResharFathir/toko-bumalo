<?php

namespace App\Services;

use App\Models\Voucher;

class VoucherService
{
    /**
     * @return array{voucher: Voucher|null, discount: float, error: string|null}
     */
    public function resolve(?string $code, float $subtotal): array
    {
        $normalized = strtoupper(trim((string) $code));

        if ($normalized === '') {
            return ['voucher' => null, 'discount' => 0.0, 'error' => null];
        }

        $voucher = Voucher::query()->where('code', $normalized)->first();

        if (! $voucher) {
            return ['voucher' => null, 'discount' => 0.0, 'error' => 'Kode voucher tidak ditemukan.'];
        }

        if (! $voucher->is_active) {
            return ['voucher' => null, 'discount' => 0.0, 'error' => 'Voucher sudah tidak aktif.'];
        }

        if ($voucher->expires_at !== null && $voucher->expires_at->isPast()) {
            return ['voucher' => null, 'discount' => 0.0, 'error' => 'Masa berlaku voucher sudah berakhir.'];
        }

        if ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) {
            return ['voucher' => null, 'discount' => 0.0, 'error' => 'Kuota penggunaan voucher sudah habis.'];
        }

        if ($subtotal < (float) $voucher->min_purchase) {
            $minFormatted = 'Rp '.number_format((float) $voucher->min_purchase, 0, ',', '.');

            return ['voucher' => null, 'discount' => 0.0, 'error' => "Minimal belanja untuk voucher ini adalah {$minFormatted}."];
        }

        return [
            'voucher' => $voucher,
            'discount' => $voucher->calculateDiscount($subtotal),
            'error' => null,
        ];
    }
}
