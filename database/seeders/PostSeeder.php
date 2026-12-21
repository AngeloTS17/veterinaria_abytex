<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\TeamMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $marina = TeamMember::query()->where('name', 'Dra. Marina Salazar')->first();
        $luis = TeamMember::query()->where('name', 'Dr. Luis Ramírez')->first();

        $posts = [
            [
                'team_member_id' => $marina?->id,
                'title' => 'Cómo proteger a tu mascota del golpe de calor en Lima',
                'slug' => 'como-proteger-a-tu-mascota-del-golpe-de-calor-en-lima',
                'category' => 'Salud y cuidados',
                'excerpt' => 'Las tardes soleadas de Lima pueden ser peligrosas para perros y gatos. Te compartimos señales de alerta y medidas simples para mantenerlos frescos.',
                'content' => <<<'TEXT'
En Lima, las temperaturas pueden subir mucho más de lo que parece, sobre todo en espacios cerrados o durante los paseos de mediodía. Los perros y gatos regulan su temperatura de forma distinta a nosotros, por lo que el calor intenso puede afectarles rápidamente.

Señales de alerta como jadeo excesivo, encías rojas, decaimiento o intentos de buscar sombra indican que tu mascota necesita ayuda inmediata. Llévala a un lugar fresco, ofrécele agua a temperatura ambiente y busca atención veterinaria si los síntomas no mejoran en pocos minutos.

Para prevenir, programa los paseos antes de las 9 a. m. o después de las 6 p. m., evita dejar a tu mascota en el auto aunque sea por pocos minutos y mantén siempre agua limpia disponible. En casa, un rincón ventilado y una toalla húmeda pueden hacer una gran diferencia.
TEXT,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(2)->setTime(9, 30),
            ],
            [
                'team_member_id' => null,
                'title' => 'Nuevos alimentos y accesorios disponibles en nuestra tienda',
                'slug' => 'nuevos-alimentos-y-accesorios-disponibles-en-nuestra-tienda',
                'category' => 'Novedades de la tienda',
                'excerpt' => 'Ampliamos nuestro pet shop con opciones de alimentación para perros y gatos, además de juguetes y productos de cuidado diario.',
                'content' => <<<'TEXT'
Renovamos nuestra tienda con nuevas presentaciones de alimento premium para perros adultos y gatos esterilizados, pensando en la nutrición y el control de peso de cada etapa de vida.

También incorporamos juguete interactivo para perros, arena sanitaria de alta absorción y productos de farmacia veterinaria que recomendamos según la evaluación de cada paciente.

Recuerda que puedes pedir tus productos directamente por WhatsApp o visitarnos en la clínica. Si no estás seguro de cuál elegir, el equipo veterinario puede orientarte según la edad, raza y condición de salud de tu mascota.
TEXT,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(8)->setTime(11, 0),
            ],
            [
                'team_member_id' => $luis?->id,
                'title' => 'Campaña de vacunación antirrábica: fechas y recomendaciones',
                'slug' => 'campana-de-vacunacion-antirrabica-fechas-y-recomendaciones',
                'category' => 'Campañas',
                'excerpt' => 'Programamos una campaña especial de vacunación antirrábica para perros y gatos. Conoce cómo preparar a tu mascota y qué llevar el día de la cita.',
                'content' => <<<'TEXT'
La vacuna antirrábica es una de las medidas de prevención más importantes para perros y gatos. Durante este mes realizaremos una campaña con horarios ampliados y registro completo en el carnet sanitario de cada mascota.

El día de la cita trae a tu mascota con correa o transportadora, su carnet sanitario si lo tienes a mano y confirma si está recibiendo algún tratamiento médico. La evaluación previa es rápida y no requiere ayuno prolongado.

Si tu mascota tiene su refuerzo pendiente, solicita tu cita por WhatsApp o desde el formulario web. Mantener las vacunas al día protege también a tu familia y a las mascotas de tu comunidad.
TEXT,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(16)->setTime(10, 15),
            ],
            [
                'team_member_id' => $marina?->id,
                'title' => 'Cinco hábitos simples para el cuidado dental de tu perro o gato',
                'slug' => 'cinco-habitos-simples-para-el-cuidado-dental-de-tu-perro-o-gato',
                'category' => 'Consejos',
                'excerpt' => 'El mal aliento y el sarro no son normales. Con estos hábitos diarios puedes cuidar la salud bucal de tu mascota y prevenir problemas mayores.',
                'content' => <<<'TEXT'
La salud dental suele pasar inadvertida hasta que aparecen molestias al comer o mal aliento persistente. Sin embargo, el cuidado bucal diario puede prevenir inflamaciones y pérdida de piezas dentales.

Empieza por acostumbrar a tu mascota al cepillado usando pasta específica para animales, nunca de uso humano. Los premios dentales y juguetes de mordida ayudan, pero no reemplazan la revisión periódica.

Revisa sus encías y dientes una vez por semana, observa si hay sangrado, sarro acumulado o cambios en el apetito y comenta cualquier hallazgo en la consulta de control. Una limpieza profesional a tiempo es más sencilla y segura.
TEXT,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(24)->setTime(15, 45),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }
}
