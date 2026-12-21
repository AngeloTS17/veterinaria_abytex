<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->randomElement(['Veterinario general', 'Veterinario cirujano', 'Veterinaria dermatóloga']),
            'specialty' => fake()->randomElement(['Medicina interna', 'Cirugía de tejidos blandos', 'Dermatología']),
            'license_number' => 'CMPV '.fake()->numberBetween(10000, 99999),
            'bio' => fake()->paragraph(),
            'photo_path' => null,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
