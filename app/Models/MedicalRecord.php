<?php

namespace App\Models;

use Database\Factories\MedicalRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $pet_id
 * @property int|null $team_member_id
 * @property Carbon $visit_date
 * @property string|null $weight_kg
 * @property string|null $temperature_c
 * @property string $reason
 * @property string|null $diagnosis
 * @property string|null $treatment
 * @property Carbon|null $next_visit_date
 * @property string|null $notes
 * @property Carbon|null $deleted_at
 * @property Pet $pet
 * @property TeamMember|null $teamMember
 */
#[Fillable([
    'pet_id',
    'team_member_id',
    'visit_date',
    'weight_kg',
    'temperature_c',
    'reason',
    'diagnosis',
    'treatment',
    'next_visit_date',
    'notes',
])]
class MedicalRecord extends Model
{
    /** @use HasFactory<MedicalRecordFactory> */
    use HasFactory;

    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'weight_kg' => 'decimal:2',
            'temperature_c' => 'decimal:1',
            'next_visit_date' => 'date',
        ];
    }

    /** @return BelongsTo<Pet, $this> */
    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    /** @return BelongsTo<TeamMember, $this> */
    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }
}
