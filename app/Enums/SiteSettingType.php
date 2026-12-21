<?php

namespace App\Enums;

enum SiteSettingType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Image = 'image';
    case Number = 'number';
    case Boolean = 'boolean';
    case Json = 'json';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Texto',
            self::Textarea => 'Texto largo',
            self::Image => 'Imagen',
            self::Number => 'Número',
            self::Boolean => 'Sí o no',
            self::Json => 'JSON',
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
