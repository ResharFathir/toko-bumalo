<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bumalo.id'],
            ['name' => 'Admin Bumalo', 'password' => 'AdminBumalo123!', 'role' => 'admin'],
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password', 'role' => 'customer'],
        );

        $this->call([
            ProductSeeder::class,
            ComparisonProductSeeder::class,
            HomeSlideSeeder::class,
            VoucherSeeder::class,
        ]);
    }
}
