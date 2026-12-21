<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => config('veterinaria.admin.email')],
            [
                'name' => config('veterinaria.admin.name'),
                'password' => Hash::make(config('veterinaria.admin.password')),
                'email_verified_at' => now(),
            ],
        );
    }
}
