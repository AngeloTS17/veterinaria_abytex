<?php

namespace App\Support;

use InvalidArgumentException;

final class WhatsApp
{
    public static function url(string $phone, string $message): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        $digits = ltrim($digits, '0');

        if ($digits === '') {
            throw new InvalidArgumentException('El número de WhatsApp no es válido.');
        }

        if (strlen($digits) === 9) {
            $digits = '51'.$digits;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }
}
