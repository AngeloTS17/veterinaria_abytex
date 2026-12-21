<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pendiente = 'pendiente';
    case Confirmada = 'confirmada';
    case EnAtencion = 'en_atencion';
    case Completada = 'completada';
    case Cancelada = 'cancelada';

    public function label(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente',
            self::Confirmada => 'Confirmada',
            self::EnAtencion => 'En atención',
            self::Completada => 'Completada',
            self::Cancelada => 'Cancelada',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->all();
    }
}
