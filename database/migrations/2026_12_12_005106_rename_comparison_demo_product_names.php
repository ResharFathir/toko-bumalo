<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BRANDS = ['Nike', 'Adidas', 'Puma', 'Asics', 'New Balance', 'Mills', 'Ortuseight'];

    private const MODELS = [
        'Nike' => ['Air Zoom Pulse', 'Street Runner', 'Flex Motion', 'Trail Sprint', 'Court Pace'],
        'Adidas' => ['Runflex Light', 'Cloud Runner', 'Speed Motion', 'Street Flex', 'Pace Pro'],
        'Puma' => ['Nitro Velocity', 'Urban Racer', 'Flex Drive', 'Rapid Pulse', 'Court Runner'],
        'Asics' => ['Gel Venture', 'Road Sprint', 'Dynamic Pace', 'Trail Flex', 'Swift Runner'],
        'New Balance' => ['Fresh Step', 'Balance Runner', 'Urban Pace', 'Flex Ride', 'Motion Core'],
        'Mills' => ['Energetic Move', 'Neo Runner', 'Prime Flex', 'Urban Sprint', 'Active Pace'],
        'Ortuseight' => ['Hyperdrive', 'Aero Pace', 'Catalyst Run', 'Hypersonic Flex', 'Solar Runner'],
    ];

    public function up(): void
    {
        for ($number = 1; $number <= 200; $number++) {
            DB::table('products')
                ->where('name', sprintf('Dataset Demo Sepatu %03d', $number))
                ->update(['name' => $this->productName($number)]);
        }
    }

    public function down(): void
    {
        for ($number = 1; $number <= 200; $number++) {
            DB::table('products')
                ->where('name', $this->productName($number))
                ->update(['name' => sprintf('Dataset Demo Sepatu %03d', $number)]);
        }
    }

    private function productName(int $number): string
    {
        $brand = self::BRANDS[($number - 1) % count(self::BRANDS)];
        $brandCycle = intdiv($number - 1, count(self::BRANDS));
        $models = self::MODELS[$brand];
        $model = $models[$brandCycle % count($models)];
        $edition = intdiv($brandCycle, count($models)) + 1;

        return sprintf('%s %s %02d', $brand, $model, $edition);
    }
};
