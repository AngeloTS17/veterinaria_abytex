<?php

namespace App\Enums;

enum PetSpecies: string
{
    case Perro = 'perro';
    case Gato = 'gato';
    case Ave = 'ave';
    case Otro = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::Perro => 'Perro',
            self::Gato => 'Gato',
            self::Ave => 'Ave',
            self::Otro => 'Otro',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $species) => [$species->value => $species->label()])
            ->all();
    }
}
