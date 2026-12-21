<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $category
 * @property string $short_description
 * @property string|null $description
 * @property string|null $price
 * @property int|null $duration_minutes
 * @property string|null $icon
 * @property string|null $image_path
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $sort_order
 * @property Collection<int, Appointment> $appointments
 */
#[Fillable([
    'name',
    'slug',
    'category',
    'short_description',
    'description',
    'price',
    'duration_minutes',
    'icon',
    'image_path',
    'is_featured',
    'is_active',
    'sort_order',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_minutes' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @return HasMany<Appointment, $this> */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
