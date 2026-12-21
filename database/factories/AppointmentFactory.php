<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Enums\PetSpecies;
use App\Models\Appointment;
use App\Models\Owner;
use App\Models\Pet;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => Owner::factory(),
            'pet_id' => Pet::factory(),
            'service_id' => Service::factory(),
            'team_member_id' => TeamMember::factory(),
            'owner_name' => fake()->name(),
            'owner_phone' => '9'.fake()->numerify('########'),
            'owner_email' => fake()->safeEmail(),
            'pet_name' => fake()->firstName(),
            'pet_species' => PetSpecies::Perro,
            'preferred_date' => fake()->dateTimeBetween('-1 week', '+2 weeks')->format('Y-m-d'),
            'preferred_time' => fake()->randomElement(['09:00:00', '11:00:00', '15:00:00', '17:30:00']),
            'reason' => fake()->sentence(10),
            'status' => AppointmentStatus::Pendiente,
            'internal_notes' => null,
        ];
    }
}
