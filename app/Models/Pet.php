<?php

namespace App\Models;

use App\Enums\PetSex;
use App\Enums\PetSpecies;
use Database\Factories\PetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $owner_id
 * @property string $name
 * @property PetSpecies $species
 * @property string|null $breed
 * @property PetSex|null $sex
 * @property Carbon|null $birth_date
 * @property string|null $weight_kg
 * @property bool $is_sterilized
 * @property string|null $allergies
 * @property string|null $photo_path
 * @property string|null $notes
 * @property Carbon|null $deleted_at
 * @property Owner $owner
 * @property Collection<int, Appointment> $appointments
 * @property Collection<int, MedicalRecord> $medicalRecords
 * @property Collection<int, Vaccination> $vaccinations
 */
#[Fillable([
    'owner_id',
    'name',
    'species',
    'breed',
    'sex',
    'birth_date',
    'weight_kg',
    'is_sterilized',
    'allergies',
    'photo_path',
    'notes',
])]
class Pet extends Model
{
    /** @use HasFactory<PetFactory> */
    use HasFactory;

    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'species' => PetSpecies::class,
            'sex' => PetSex::class,
            'birth_date' => 'date',
            'weight_kg' => 'decimal:2',
            'is_sterilized' => 'boolean',
        ];
    }

    /** @return BelongsTo<Owner, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /** @return HasMany<Appointment, $this> */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /** @return HasMany<MedicalRecord, $this> */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    /** @return HasMany<Vaccination, $this> */
    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }
}
