<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'slug' => fn (array $attributes) => Str::slug($attributes['name']),
            'category' => fake()->randomElement(['Consultas', 'Prevención', 'Estética', 'Cirugía', 'Emergencias']),
            'short_description' => fake()->sentence(8),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 30, 400),
            'duration_minutes' => fake()->randomElement([15, 30, 45, 60, 90, 120]),
            'icon' => fake()->randomElement(['stethoscope', 'syringe', 'shield-check', 'scissors', 'heart-pulse']),
            'image_path' => null,
            'is_featured' => fake()->boolean(40),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
