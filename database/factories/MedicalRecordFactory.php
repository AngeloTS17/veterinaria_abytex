<?php

namespace Database\Factories;

use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pet_id' => Pet::factory(),
            'team_member_id' => TeamMember::factory(),
            'visit_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'weight_kg' => fake()->randomFloat(2, 2, 40),
            'temperature_c' => fake()->randomFloat(1, 37, 40),
            'reason' => fake()->sentence(8),
            'diagnosis' => fake()->sentence(6),
            'treatment' => fake()->sentence(10),
            'next_visit_date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            'notes' => null,
        ];
    }
}
