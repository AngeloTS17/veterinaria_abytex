<?php

namespace Database\Factories;

use App\Enums\VaccinationType;
use App\Models\Pet;
use App\Models\Vaccination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vaccination>
 */
class VaccinationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pet_id' => Pet::factory(),
            'type' => VaccinationType::Vacuna,
            'name' => fake()->randomElement(['Antirrábica', 'Parvovirus', 'Moquillo', 'Trivalente felina']),
            'applied_date' => fake()->dateTimeBetween('-1 year', '-1 month')->format('Y-m-d'),
            'next_due_date' => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'batch_number' => 'L-'.fake()->numerify('####'),
            'notes' => null,
        ];
    }
}
