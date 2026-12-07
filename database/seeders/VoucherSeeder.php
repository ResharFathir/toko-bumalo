<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'code' => 'BUMALO10',
                'name' => 'Diskon Pelanggan Baru 10%',
                'type' => 'percentage',
                'value' => 10,
                'min_purchase' => 500000,
                'max_discount' => 150000,
                'usage_limit' => 200,
                'is_active' => true,
            ],
            [
                'code' => 'LANGKAH50',
                'name' => 'Potongan Langsung Rp 50.000',
                'type' => 'fixed',
                'value' => 50000,
                'min_purchase' => 750000,
                'max_discount' => null,
                'usage_limit' => 100,
                'is_active' => true,
            ],
            [
                'code' => 'PEKANBARU25',
                'name' => 'Promo Spesial Pekanbaru Rp 25.000',
                'type' => 'fixed',
                'value' => 25000,
                'min_purchase' => 300000,
                'max_discount' => null,
                'usage_limit' => null,
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(['code' => $voucher['code']], $voucher);
        }
    }
}
