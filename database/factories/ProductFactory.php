<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'slug' => fn (array $attributes) => Str::slug($attributes['name']),
            'category' => fake()->randomElement(['Alimentos', 'Farmacia', 'Accesorios']),
            'price' => fake()->randomFloat(2, 20, 250),
            'stock' => fake()->numberBetween(0, 40),
            'min_stock' => 5,
            'short_description' => fake()->sentence(8),
            'image_path' => null,
            'is_featured' => fake()->boolean(40),
            'is_active' => true,
        ];
    }
}
