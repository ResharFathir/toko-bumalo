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
        $category = fake()->randomElement(['Pria', 'Wanita', 'Anak-anak', 'Unisex']);
        $sizes = match ($category) {
            'Anak-anak' => ['29', '30', '31', '32', '33'],
            'Wanita' => ['36', '37', '38', '39', '40'],
            default => ['39', '40', '41', '42', '43'],
        };
        $price = fake()->numberBetween(300000, 1800000);

        return [
            'name' => fake()->words(3, true),
            'brand' => fake()->randomElement(['Nike', 'Adidas', 'Puma', 'Asics', 'New Balance', 'Mills', 'Ortuseight']),
            'category' => $category,
            'price' => $price,
            'compare_at_price' => fake()->boolean(25) ? $price + fake()->numberBetween(10000, 500000) : null,
            'stock' => fake()->numberBetween(0, 50),
            'sizes' => $sizes,
            'description' => fake()->sentence(),
            'image' => fake()->randomElement([
                'assets/images/men-01.jpg',
                'assets/images/men-02.jpg',
                'assets/images/men-03.jpg',
                'assets/images/women-01.jpg',
                'assets/images/women-02.jpg',
                'assets/images/women-03.jpg',
                'assets/images/kid-01.jpg',
                'assets/images/kid-02.jpg',
                'assets/images/kid-03.jpg',
                'assets/images/single-product-01.jpg',
                'assets/images/single-product-02.jpg',
            ]),
            'is_active' => true,
        ];
    }
}
