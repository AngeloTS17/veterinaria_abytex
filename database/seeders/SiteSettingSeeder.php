<?php

namespace Database\Seeders;

use App\Enums\SiteSettingType;
use App\Models\SiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $settings = [
            ['identidad', 'site_name', 'Veterinaria Abytex', SiteSettingType::Text],
            ['identidad', 'tagline', 'Cuidamos de tus mascotas como familia', SiteSettingType::Text],
            ['identidad', 'logo_path', null, SiteSettingType::Image],
            ['identidad', 'hero_title', 'Atención veterinaria que tu mascota merece', SiteSettingType::Text],
            ['identidad', 'hero_subtitle', 'Consultas, vacunas, cirugías y farmacia en un solo lugar, con un equipo que escucha y acompaña a tu familia en cada etapa.', SiteSettingType::Textarea],
            ['identidad', 'hero_image_path', null, SiteSettingType::Image],
            ['identidad', 'hero_stat_pets', '1200', SiteSettingType::Number],
            ['identidad', 'hero_stat_years', '12', SiteSettingType::Number],
            ['identidad', 'hero_stat_doctors', '3', SiteSettingType::Number],
            ['contacto', 'phone', '+51 999 888 777', SiteSettingType::Text],
            ['contacto', 'whatsapp', '999888777', SiteSettingType::Text],
            ['contacto', 'email', 'contacto@veterinariaabytex.com', SiteSettingType::Text],
            ['contacto', 'address', 'Av. Primavera 1234, Urb. Las Gardenias, Surco, Lima', SiteSettingType::Textarea],
            ['contacto', 'schedule', "Lunes a sábado: 8:00 a. m. - 8:00 p. m.\nDomingos: 9:00 a. m. - 2:00 p. m.", SiteSettingType::Textarea],
            ['contacto', 'emergency_phone', '+51 987 654 321', SiteSettingType::Text],
            ['contacto', 'maps_embed', 'https://www.google.com/maps?q=Av.+Primavera+1234,+Surco,+Lima&output=embed', SiteSettingType::Textarea],
            ['redes', 'facebook', 'https://facebook.com/veterinariaabytex', SiteSettingType::Text],
            ['redes', 'instagram', 'https://instagram.com/veterinariaabytex', SiteSettingType::Text],
            ['redes', 'tiktok', 'https://tiktok.com/@veterinariaabytex', SiteSettingType::Text],
            ['seo', 'meta_title', 'Veterinaria Abytex | Salud y bienestar para tus mascotas en Lima', SiteSettingType::Text],
            ['seo', 'meta_description', 'Clínica veterinaria en Surco con consultas, vacunas, cirugías, farmacia y atención de emergencias para perros y gatos.', SiteSettingType::Textarea],
        ];

        foreach ($settings as [$group, $key, $value, $type]) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $value,
                    'type' => $type,
                ],
            );
        }
    }
}
