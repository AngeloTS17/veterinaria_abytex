<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'team_member_id' => null,
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Salud y cuidados', 'Novedades de la tienda', 'Campañas', 'Consejos']),
            'excerpt' => fake()->sentence(14),
            'content' => fake()->paragraphs(3, true),
            'image_path' => null,
            'is_featured' => false,
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 20)),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }
}
