<?php

namespace App\Enums;

enum PetSex: string
{
    case Macho = 'macho';
    case Hembra = 'hembra';

    public function label(): string
    {
        return match ($this) {
            self::Macho => 'Macho',
            self::Hembra => 'Hembra',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $sex) => [$sex->value => $sex->label()])
            ->all();
    }
}
