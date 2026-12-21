<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            CatalogoSeeder::class,
            EquipoContenidoSeeder::class,
            PostSeeder::class,
            ClientesSeeder::class,
            ClinicaSeeder::class,
        ]);
    }
}
