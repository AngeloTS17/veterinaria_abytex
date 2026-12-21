<?php

namespace Database\Seeders;

use App\Enums\PetSex;
use App\Enums\PetSpecies;
use App\Models\Owner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientesSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $owners = [
            [
                'name' => 'Carla Mendoza',
                'phone' => '987654321',
                'email' => 'carla.mendoza@example.com',
                'address' => 'Av. Primavera 1234, Surco, Lima',
                'notes' => 'Prefiere citas por la mañana.',
            ],
            [
                'name' => 'Jorge Paredes',
                'phone' => '976543210',
                'email' => 'jorge.paredes@example.com',
                'address' => 'Calle Las Palmas 456, Surco, Lima',
                'notes' => null,
            ],
            [
                'name' => 'Rosa Quispe',
                'phone' => '965432109',
                'email' => 'rosa.quispe@example.com',
                'address' => 'Jr. Amazonas 789, Miraflores, Lima',
                'notes' => 'Mascota con sensibilidad digestiva.',
            ],
            [
                'name' => 'Diego Torres',
                'phone' => '954321098',
                'email' => 'diego.torres@example.com',
                'address' => 'Av. Brena 321, Surco, Lima',
                'notes' => null,
            ],
        ];

        $ownersById = [];

        foreach ($owners as $owner) {
            $ownersById[$owner['name']] = Owner::query()->updateOrCreate(
                ['phone' => $owner['phone']],
                $owner,
            );
        }

        $pets = [
            [
                'owner' => 'Carla Mendoza',
                'name' => 'Milo',
                'species' => PetSpecies::Perro,
                'breed' => 'Labrador retriever',
                'sex' => PetSex::Macho,
                'birth_date' => '2021-04-10',
                'weight_kg' => '28.50',
                'is_sterilized' => true,
                'allergies' => 'Ninguna conocida',
            ],
            [
                'owner' => 'Jorge Paredes',
                'name' => 'Luna',
                'species' => PetSpecies::Gato,
                'breed' => 'Siamés',
                'sex' => PetSex::Hembra,
                'birth_date' => '2022-08-15',
                'weight_kg' => '4.20',
                'is_sterilized' => true,
                'allergies' => null,
            ],
            [
                'owner' => 'Rosa Quispe',
                'name' => 'Thor',
                'species' => PetSpecies::Perro,
                'breed' => 'Golden retriever',
                'sex' => PetSex::Macho,
                'birth_date' => '2020-02-20',
                'weight_kg' => '32.00',
                'is_sterilized' => false,
                'allergies' => 'Pollo',
            ],
            [
                'owner' => 'Diego Torres',
                'name' => 'Simba',
                'species' => PetSpecies::Gato,
                'breed' => 'Persa',
                'sex' => PetSex::Macho,
                'birth_date' => '2023-01-05',
                'weight_kg' => '3.80',
                'is_sterilized' => false,
                'allergies' => null,
            ],
            [
                'owner' => 'Carla Mendoza',
                'name' => 'Nina',
                'species' => PetSpecies::Perro,
                'breed' => 'Mestiza',
                'sex' => PetSex::Hembra,
                'birth_date' => '2019-11-30',
                'weight_kg' => '14.60',
                'is_sterilized' => true,
                'allergies' => null,
            ],
        ];

        foreach ($pets as $pet) {
            $owner = $ownersById[$pet['owner']];
            unset($pet['owner']);

            $owner->pets()->updateOrCreate(
                ['name' => $pet['name']],
                $pet,
            );
        }
    }
}
