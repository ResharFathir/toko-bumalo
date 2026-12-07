<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'brand' => fake()->randomElement(['Nike', 'Adidas', 'Puma']),
            'category' => fake()->randomElement(['Pria', 'Wanita', 'Anak-anak']),
            'price' => fake()->numberBetween(300000, 1800000),
            'stock' => fake()->numberBetween(0, 50),
            'sizes' => ['39', '40', '41'],
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
