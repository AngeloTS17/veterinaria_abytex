<?php

namespace Database\Factories;

use App\Enums\PetSex;
use App\Enums\PetSpecies;
use App\Models\Owner;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => Owner::factory(),
            'name' => fake()->firstName(),
            'species' => PetSpecies::Perro,
            'breed' => fake()->word(),
            'sex' => fake()->randomElement(PetSex::cases()),
            'birth_date' => fake()->dateTimeBetween('-10 years', '-1 year')->format('Y-m-d'),
            'weight_kg' => fake()->randomFloat(2, 2, 40),
            'is_sterilized' => false,
            'allergies' => null,
            'photo_path' => null,
            'notes' => null,
        ];
    }
}
