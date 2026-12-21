<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $services = [
            [
                'name' => 'Consulta general',
                'slug' => 'consulta-general',
                'category' => 'Consultas',
                'short_description' => 'Evaluación completa de la salud de tu mascota y plan de cuidado personalizado.',
                'description' => 'Revisamos signos vitales, peso, estado de ánimo y antecedentes. Entregamos un diagnóstico claro y las recomendaciones necesarias para tu mascota.',
                'price' => '60.00',
                'duration_minutes' => 30,
                'icon' => 'stethoscope',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Vacunación',
                'slug' => 'vacunacion',
                'category' => 'Prevención',
                'short_description' => 'Esquemas de vacunación para perros y gatos según su edad y estilo de vida.',
                'description' => 'Aplicamos vacunas esenciales y recordatorios, con registro en el carnet sanitario de tu mascota.',
                'price' => '45.00',
                'duration_minutes' => 20,
                'icon' => 'syringe',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Desparasitación',
                'slug' => 'desparasitacion',
                'category' => 'Prevención',
                'short_description' => 'Tratamientos internos y externos para mantener a tu mascota protegida.',
                'description' => 'Identificamos el tipo de parásito y aplicamos el tratamiento adecuado, indicando la frecuencia de repetición.',
                'price' => '35.00',
                'duration_minutes' => 15,
                'icon' => 'shield-check',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Baño y peluquería',
                'slug' => 'bano-y-peluqueria',
                'category' => 'Estética',
                'short_description' => 'Baño, secado, cepillado y corte con productos seguros para su piel.',
                'description' => 'Cuidamos el pelaje y la piel de tu mascota con productos de calidad, cuidando especialmente orejas, uñas y zonas sensibles.',
                'price' => '80.00',
                'duration_minutes' => 60,
                'icon' => 'scissors',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Esterilización',
                'slug' => 'esterilizacion',
                'category' => 'Cirugía',
                'short_description' => 'Cirugía de esterilización con evaluación previa y seguimiento postoperatorio.',
                'description' => 'Realizamos evaluación clínica, análisis básicos y cirugía con anestesia segura, además de indicaciones para una recuperación tranquila.',
                'price' => '350.00',
                'duration_minutes' => 120,
                'icon' => 'heart-pulse',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Emergencias 24 horas',
                'slug' => 'emergencias-24-horas',
                'category' => 'Emergencias',
                'short_description' => 'Atención urgente las 24 horas para situaciones que no pueden esperar.',
                'description' => 'Atendemos intoxicaciones, traumatismos, dificultad respiratoria y otras urgencias. Llama primero al teléfono de emergencias para preparar tu llegada.',
                'price' => '120.00',
                'duration_minutes' => 45,
                'icon' => 'ambulance',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }

        $products = [
            [
                'name' => 'Alimento premium perros adultos 15 kg',
                'slug' => 'alimento-premium-perros-adultos-15-kg',
                'category' => 'Alimentos',
                'price' => '189.00',
                'stock' => 24,
                'min_stock' => 6,
                'short_description' => 'Nutrición completa para perros adultos de raza mediana y grande.',
                'is_featured' => true,
            ],
            [
                'name' => 'Alimento para gatos esterilizados 4 kg',
                'slug' => 'alimento-para-gatos-esterilizados-4-kg',
                'category' => 'Alimentos',
                'price' => '98.00',
                'stock' => 15,
                'min_stock' => 5,
                'short_description' => 'Control de peso y salud urinaria para gatos esterilizados.',
                'is_featured' => true,
            ],
            [
                'name' => 'Antipulgas y garrapatas para perros',
                'slug' => 'antipulgas-y-garrapatas-para-perros',
                'category' => 'Farmacia',
                'price' => '65.00',
                'stock' => 30,
                'min_stock' => 8,
                'short_description' => 'Protección mensual contra pulgas, garrapatas y ácaros.',
                'is_featured' => false,
            ],
            [
                'name' => 'Vacuna antirrábica',
                'slug' => 'vacuna-antirrabica',
                'category' => 'Farmacia',
                'price' => '38.00',
                'stock' => 40,
                'min_stock' => 10,
                'short_description' => 'Inmunización anual recomendada para perros y gatos.',
                'is_featured' => false,
            ],
            [
                'name' => 'Juguete interactivo para perros',
                'slug' => 'juguete-interactivo-para-perros',
                'category' => 'Accesorios',
                'price' => '45.00',
                'stock' => 12,
                'min_stock' => 5,
                'short_description' => 'Estimula la mente y el juego diario de tu perro.',
                'is_featured' => false,
            ],
            [
                'name' => 'Arena sanitaria para gatos 10 kg',
                'slug' => 'arena-sanitaria-para-gatos-10-kg',
                'category' => 'Accesorios',
                'price' => '55.00',
                'stock' => 3,
                'min_stock' => 5,
                'short_description' => 'Alta absorción y control de olores para el arenero de tu gato.',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                $product,
            );
        }
    }
}
