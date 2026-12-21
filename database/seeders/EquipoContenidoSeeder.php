<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipoContenidoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $team = [
            [
                'name' => 'Dra. Marina Salazar',
                'role' => 'Veterinaria general',
                'specialty' => 'Medicina interna de perros y gatos',
                'license_number' => 'CMPV 12345',
                'bio' => 'Más de 12 años acompañando a familias limeñas en el cuidado preventivo y clínico de sus mascotas.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Dr. Luis Ramírez',
                'role' => 'Veterinario cirujano',
                'specialty' => 'Cirugía de tejidos blandos',
                'license_number' => 'CMPV 23456',
                'bio' => 'Especializado en cirugías de esterilización y procedimientos ambulatorios con énfasis en manejo seguro del dolor.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Dra. Andrea Flores',
                'role' => 'Veterinaria dermatóloga',
                'specialty' => 'Dermatología y nutrición',
                'license_number' => 'CMPV 34567',
                'bio' => 'Ayuda a resolver problemas de piel, pelaje y alimentación con planes claros y seguimiento cercano.',
                'sort_order' => 3,
            ],
        ];

        foreach ($team as $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                $member,
            );
        }

        $testimonials = [
            [
                'client_name' => 'Carla Mendoza',
                'pet_name' => 'Milo',
                'pet_species' => 'Perro',
                'rating' => 5,
                'comment' => 'Nos atendieron el mismo día. Explicaron cada paso del tratamiento y Milo salió tranquilo. Muy recomendables.',
            ],
            [
                'client_name' => 'Jorge Paredes',
                'pet_name' => 'Luna',
                'pet_species' => 'Gata',
                'rating' => 5,
                'comment' => 'El equipo fue muy paciente con Luna, que es tímida. El carnet sanitario al día y recordatorios puntuales.',
            ],
            [
                'client_name' => 'Rosa Quispe',
                'pet_name' => 'Thor',
                'pet_species' => 'Perro',
                'rating' => 4,
                'comment' => 'Buena atención y precios claros. La sala de espera es cómoda y la cirugía de Thor salió muy bien.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['client_name' => $testimonial['client_name'], 'pet_name' => $testimonial['pet_name']],
                $testimonial,
            );
        }

        $faqs = [
            [
                'question' => '¿Cuánto dura una consulta general?',
                'answer' => 'La consulta dura aproximadamente 30 minutos. Si se requieren exámenes adicionales, te avisaremos antes de realizarlos.',
                'sort_order' => 1,
            ],
            [
                'question' => '¿Atienden emergencias fuera del horario regular?',
                'answer' => 'Sí. Contamos con atención de emergencias las 24 horas. Llama al número de urgencias para que podamos preparar tu llegada.',
                'sort_order' => 2,
            ],
            [
                'question' => '¿Necesito agendar cita para vacunar a mi mascota?',
                'answer' => 'Recomendamos agendar para evitar esperas. Si es una emergencia, puedes acudir directamente a la clínica.',
                'sort_order' => 3,
            ],
            [
                'question' => '¿Ofrecen servicios de baño y peluquería?',
                'answer' => 'Sí, realizamos baño, secado, cepillado y corte. El precio depende del tamaño y estado del pelaje.',
                'sort_order' => 4,
            ],
            [
                'question' => '¿Puedo pagar con tarjeta?',
                'answer' => 'Aceptamos efectivo, tarjetas de crédito y débito, además de transferencias. Te entregamos tu comprobante al finalizar.',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                $faq,
            );
        }
    }
}
