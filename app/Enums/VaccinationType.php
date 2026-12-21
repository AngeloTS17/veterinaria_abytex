<?php

namespace App\Enums;

enum VaccinationType: string
{
    case Vacuna = 'vacuna';
    case Desparasitacion = 'desparasitacion';

    public function label(): string
    {
        return match ($this) {
            self::Vacuna => 'Vacuna',
            self::Desparasitacion => 'Desparasitación',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type) => [$type->value => $type->label()])
            ->all();
    }
}
