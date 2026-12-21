<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $client_name
 * @property string|null $pet_name
 * @property string|null $pet_species
 * @property int $rating
 * @property string $comment
 * @property bool $is_visible
 */
#[Fillable([
    'client_name',
    'pet_name',
    'pet_species',
    'rating',
    'comment',
    'is_visible',
])]
class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}
