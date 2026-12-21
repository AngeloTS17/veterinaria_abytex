<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\VaccinationType;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Owner;
use App\Models\Pet;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Vaccination;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClinicaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $consulta = Service::query()->where('slug', 'consulta-general')->firstOrFail();
        $vacunacion = Service::query()->where('slug', 'vacunacion')->firstOrFail();
        $esterilizacion = Service::query()->where('slug', 'esterilizacion')->firstOrFail();
        $emergencia = Service::query()->where('slug', 'emergencias-24-horas')->firstOrFail();

        $marina = TeamMember::query()->where('name', 'Dra. Marina Salazar')->firstOrFail();
        $luis = TeamMember::query()->where('name', 'Dr. Luis Ramírez')->firstOrFail();

        $carla = Owner::query()->where('phone', '987654321')->firstOrFail();
        $jorge = Owner::query()->where('phone', '976543210')->firstOrFail();
        $rosa = Owner::query()->where('phone', '965432109')->firstOrFail();
        $diego = Owner::query()->where('phone', '954321098')->firstOrFail();

        $milo = Pet::query()->where('name', 'Milo')->firstOrFail();
        $luna = Pet::query()->where('name', 'Luna')->firstOrFail();
        $thor = Pet::query()->where('name', 'Thor')->firstOrFail();
        $simba = Pet::query()->where('name', 'Simba')->firstOrFail();
        $nina = Pet::query()->where('name', 'Nina')->firstOrFail();

        $appointments = [
            [
                'owner' => $carla,
                'pet' => $milo,
                'service' => $consulta,
                'team' => $marina,
                'owner_name' => 'Carla Mendoza',
                'owner_phone' => '987654321',
                'owner_email' => 'carla.mendoza@example.com',
                'pet_name' => 'Milo',
                'pet_species' => 'perro',
                'preferred_date' => today()->toDateString(),
                'preferred_time' => '10:00:00',
                'reason' => 'Control general y revisión de peso.',
                'status' => AppointmentStatus::Pendiente,
                'internal_notes' => null,
            ],
            [
                'owner' => $jorge,
                'pet' => $luna,
                'service' => $vacunacion,
                'team' => $marina,
                'owner_name' => 'Jorge Paredes',
                'owner_phone' => '976543210',
                'owner_email' => 'jorge.paredes@example.com',
                'pet_name' => 'Luna',
                'pet_species' => 'gato',
                'preferred_date' => today()->toDateString(),
                'preferred_time' => '11:30:00',
                'reason' => 'Refuerzo de vacuna trivalente.',
                'status' => AppointmentStatus::Confirmada,
                'internal_notes' => 'Llegar 10 minutos antes para revisión inicial.',
            ],
            [
                'owner' => $rosa,
                'pet' => $thor,
                'service' => $emergencia,
                'team' => $luis,
                'owner_name' => 'Rosa Quispe',
                'owner_phone' => '965432109',
                'owner_email' => 'rosa.quispe@example.com',
                'pet_name' => 'Thor',
                'pet_species' => 'perro',
                'preferred_date' => today()->toDateString(),
                'preferred_time' => '09:30:00',
                'reason' => 'Molestias digestivas desde el día anterior.',
                'status' => AppointmentStatus::EnAtencion,
                'internal_notes' => 'Priorizar evaluación de abdomen.',
            ],
            [
                'owner' => $diego,
                'pet' => $simba,
                'service' => $consulta,
                'team' => $marina,
                'owner_name' => 'Diego Torres',
                'owner_phone' => '954321098',
                'owner_email' => 'diego.torres@example.com',
                'pet_name' => 'Simba',
                'pet_species' => 'gato',
                'preferred_date' => today()->subDays(7)->toDateString(),
                'preferred_time' => '16:00:00',
                'reason' => 'Revisión dermatológica.',
                'status' => AppointmentStatus::Completada,
                'internal_notes' => 'Seguimiento en dos semanas.',
            ],
            [
                'owner' => $carla,
                'pet' => $nina,
                'service' => $esterilizacion,
                'team' => $luis,
                'owner_name' => 'Carla Mendoza',
                'owner_phone' => '987654321',
                'owner_email' => 'carla.mendoza@example.com',
                'pet_name' => 'Nina',
                'pet_species' => 'perro',
                'preferred_date' => today()->addDays(2)->toDateString(),
                'preferred_time' => '08:30:00',
                'reason' => 'Evaluación previa a esterilización.',
                'status' => AppointmentStatus::Cancelada,
                'internal_notes' => 'La clienta reprogramó por motivos personales.',
            ],
        ];

        foreach ($appointments as $appointment) {
            $owner = $appointment['owner'];
            $pet = $appointment['pet'];
            $service = $appointment['service'];
            $team = $appointment['team'];

            unset($appointment['owner'], $appointment['pet'], $appointment['service'], $appointment['team']);

            Appointment::query()->updateOrCreate(
                [
                    'owner_name' => $appointment['owner_name'],
                    'pet_name' => $appointment['pet_name'],
                    'preferred_date' => $appointment['preferred_date'],
                ],
                array_merge($appointment, [
                    'owner_id' => $owner->id,
                    'pet_id' => $pet->id,
                    'service_id' => $service->id,
                    'team_member_id' => $team->id,
                ]),
            );
        }

        $records = [
            [
                'pet' => $milo,
                'team' => $marina,
                'visit_date' => today()->subDays(30)->toDateString(),
                'weight_kg' => '28.20',
                'temperature_c' => '38.4',
                'reason' => 'Control preventivo anual.',
                'diagnosis' => 'Mascota clínicamente sana.',
                'treatment' => 'Mantener dieta actual y paseos diarios.',
                'next_visit_date' => today()->addDays(60)->toDateString(),
                'notes' => null,
            ],
            [
                'pet' => $luna,
                'team' => $marina,
                'visit_date' => today()->subDays(20)->toDateString(),
                'weight_kg' => '4.10',
                'temperature_c' => '38.7',
                'reason' => 'Revisión por cambios en el apetito.',
                'diagnosis' => 'Gastritis leve.',
                'treatment' => 'Dieta de fácil digestión por cinco días.',
                'next_visit_date' => today()->addDays(10)->toDateString(),
                'notes' => 'Mejoría reportada por el dueño.',
            ],
            [
                'pet' => $thor,
                'team' => $luis,
                'visit_date' => today()->subDays(10)->toDateString(),
                'weight_kg' => '31.80',
                'temperature_c' => '39.1',
                'reason' => 'Diarrea persistente.',
                'diagnosis' => 'Intoxicación alimentaria leve.',
                'treatment' => 'Hidratación y antibiótico indicado.',
                'next_visit_date' => today()->addDays(7)->toDateString(),
                'notes' => null,
            ],
        ];

        foreach ($records as $record) {
            $pet = $record['pet'];
            $team = $record['team'];

            unset($record['pet'], $record['team']);

            MedicalRecord::query()->updateOrCreate(
                [
                    'pet_id' => $pet->id,
                    'visit_date' => $record['visit_date'],
                ],
                array_merge($record, [
                    'pet_id' => $pet->id,
                    'team_member_id' => $team->id,
                ]),
            );
        }

        $vaccinations = [
            [
                'pet' => $milo,
                'type' => VaccinationType::Vacuna,
                'name' => 'Antirrábica',
                'applied_date' => today()->subMonths(6)->toDateString(),
                'next_due_date' => today()->addMonths(6)->toDateString(),
                'batch_number' => 'L-1024',
                'notes' => 'Al día.',
            ],
            [
                'pet' => $luna,
                'type' => VaccinationType::Desparasitacion,
                'name' => 'Desparasitación interna',
                'applied_date' => today()->subDays(20)->toDateString(),
                'next_due_date' => today()->addDays(10)->toDateString(),
                'batch_number' => 'D-2048',
                'notes' => 'Próxima dosis en menos de 15 días.',
            ],
            [
                'pet' => $thor,
                'type' => VaccinationType::Vacuna,
                'name' => 'Moquillo',
                'applied_date' => today()->subMonths(13)->toDateString(),
                'next_due_date' => today()->subMonth()->toDateString(),
                'batch_number' => 'L-3072',
                'notes' => 'Refuerzo vencido, contactar al dueño.',
            ],
            [
                'pet' => $simba,
                'type' => VaccinationType::Vacuna,
                'name' => 'Trivalente felina',
                'applied_date' => today()->subMonths(2)->toDateString(),
                'next_due_date' => today()->addMonths(10)->toDateString(),
                'batch_number' => 'L-4096',
                'notes' => null,
            ],
            [
                'pet' => $nina,
                'type' => VaccinationType::Desparasitacion,
                'name' => 'Desparasitación externa',
                'applied_date' => today()->subDays(45)->toDateString(),
                'next_due_date' => today()->addDays(15)->toDateString(),
                'batch_number' => 'D-5120',
                'notes' => 'Aplicar recordatorio en 15 días.',
            ],
        ];

        foreach ($vaccinations as $vaccination) {
            $pet = $vaccination['pet'];

            unset($vaccination['pet']);

            Vaccination::query()->updateOrCreate(
                [
                    'pet_id' => $pet->id,
                    'name' => $vaccination['name'],
                ],
                array_merge($vaccination, ['pet_id' => $pet->id]),
            );
        }
    }
}
