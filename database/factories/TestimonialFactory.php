<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_name' => fake()->name(),
            'pet_name' => fake()->firstName(),
            'pet_species' => fake()->randomElement(['perro', 'gato']),
            'rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->sentence(14),
            'is_visible' => true,
        ];
    }
}
