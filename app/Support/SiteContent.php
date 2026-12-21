<?php

namespace App\Support;

use App\Models\SiteSetting;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Throwable;

final class SiteContent
{
    /** @var array<string, string> */
    private const DEFAULTS = [
        'site_name' => 'Veterinaria Abytex',
        'tagline' => 'Cuidamos de tus mascotas como familia',
        'logo_path' => '',
        'hero_title' => 'Atención veterinaria que tu mascota merece',
        'hero_subtitle' => 'Consultas, vacunas, cirugías y farmacia en un solo lugar, con un equipo que escucha y acompaña a tu familia en cada etapa.',
        'hero_image_path' => '',
        'hero_stat_pets' => '1200',
        'hero_stat_years' => '12',
        'hero_stat_doctors' => '3',
        'phone' => '+51 999 888 777',
        'whatsapp' => '999888777',
        'email' => 'contacto@veterinariaabytex.com',
        'address' => 'Av. Primavera 1234, Urb. Las Gardenias, Surco, Lima',
        'schedule' => "Lunes a sábado: 8:00 a. m. - 8:00 p. m.\nDomingos: 9:00 a. m. - 2:00 p. m.",
        'emergency_phone' => '+51 987 654 321',
        'maps_embed' => 'https://www.google.com/maps?q=Av.+Primavera+1234,+Surco,+Lima&output=embed',
        'facebook' => 'https://facebook.com/veterinariaabytex',
        'instagram' => 'https://instagram.com/veterinariaabytex',
        'tiktok' => 'https://tiktok.com/@veterinariaabytex',
        'meta_title' => 'Veterinaria Abytex | Salud y bienestar para tus mascotas en Lima',
        'meta_description' => 'Clínica veterinaria en Surco con consultas, vacunas, cirugías, farmacia y atención de emergencias para perros y gatos.',
    ];

    /**
     * @return array<string, string>
     */
    public static function settings(): array
    {
        $settings = self::DEFAULTS;

        try {
            $values = SiteSetting::query()->pluck('value', 'key')->all();

            foreach ($values as $key => $value) {
                if (! is_string($key) || ! is_string($value) || trim($value) === '') {
                    continue;
                }

                $settings[$key] = $value;
            }
        } catch (Throwable) {
            // Mantiene los valores por defecto si la tabla aún no está disponible.
        }

        return $settings;
    }

    public static function price(?string $price): string
    {
        if ($price === null || trim($price) === '') {
            return 'A consultar';
        }

        return 'S/ '.number_format((float) $price, 2);
    }

    public static function imageUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        return $disk->url($path);
    }

    /**
     * @param  array<string, string>|null  $settings
     */
    public static function whatsappUrl(string $message, ?array $settings = null): string
    {
        $settings ??= self::settings();

        $number = $settings['whatsapp'] ?? '';

        if (trim($number) === '') {
            $number = $settings['phone'] ?? '';
        }

        try {
            return WhatsApp::url($number, $message);
        } catch (InvalidArgumentException) {
            return '#';
        }
    }

    /**
     * @return list<string>
     */
    public static function paragraphs(?string $content): array
    {
        if ($content === null) {
            return [];
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", trim($content));

        if ($normalized === '') {
            return [];
        }

        $chunks = preg_split("/\n\s*\n/", $normalized) ?: [];
        $paragraphs = [];

        foreach ($chunks as $chunk) {
            $clean = trim(preg_replace('/\s*\n\s*/', ' ', $chunk) ?? $chunk);

            if ($clean !== '') {
                $paragraphs[] = $clean;
            }
        }

        return $paragraphs;
    }

    public static function date(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        return $date->copy()->locale('es')->translatedFormat('j \d\e F \d\e Y');
    }

    /**
     * @return list<string>
     */
    public static function lines(?string $text): array
    {
        if ($text === null) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }
}
