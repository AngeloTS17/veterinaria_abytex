<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\PetSpecies;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $owner_id
 * @property int|null $pet_id
 * @property int|null $service_id
 * @property int|null $team_member_id
 * @property string $owner_name
 * @property string $owner_phone
 * @property string|null $owner_email
 * @property string $pet_name
 * @property PetSpecies|null $pet_species
 * @property Carbon $preferred_date
 * @property string|null $preferred_time
 * @property string|null $reason
 * @property AppointmentStatus $status
 * @property string|null $internal_notes
 * @property Owner|null $owner
 * @property Pet|null $pet
 * @property Service|null $service
 * @property TeamMember|null $teamMember
 */
#[Fillable([
    'owner_id',
    'pet_id',
    'service_id',
    'team_member_id',
    'owner_name',
    'owner_phone',
    'owner_email',
    'pet_name',
    'pet_species',
    'preferred_date',
    'preferred_time',
    'reason',
    'status',
    'internal_notes',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'pendiente',
    ];

    protected function casts(): array
    {
        return [
            'pet_species' => PetSpecies::class,
            'preferred_date' => 'date',
            'status' => AppointmentStatus::class,
        ];
    }

    /** @return BelongsTo<Owner, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /** @return BelongsTo<Pet, $this> */
    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return BelongsTo<TeamMember, $this> */
    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }
}
