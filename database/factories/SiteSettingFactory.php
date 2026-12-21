<?php

namespace Database\Factories;

use App\Enums\SiteSettingType;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group' => fake()->randomElement(['identidad', 'contacto', 'redes', 'seo']),
            'key' => fake()->unique()->slug(2),
            'value' => fake()->sentence(4),
            'type' => SiteSettingType::Text,
        ];
    }
}
