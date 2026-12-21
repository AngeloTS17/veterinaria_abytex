<?php

namespace App\Models;

use App\Enums\VaccinationType;
use Database\Factories\VaccinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $pet_id
 * @property VaccinationType $type
 * @property string $name
 * @property Carbon $applied_date
 * @property Carbon|null $next_due_date
 * @property string|null $batch_number
 * @property string|null $notes
 * @property Pet $pet
 */
#[Fillable([
    'pet_id',
    'type',
    'name',
    'applied_date',
    'next_due_date',
    'batch_number',
    'notes',
])]
class Vaccination extends Model
{
    /** @use HasFactory<VaccinationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => VaccinationType::class,
            'applied_date' => 'date',
            'next_due_date' => 'date',
        ];
    }

    /** @return BelongsTo<Pet, $this> */
    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}
