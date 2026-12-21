<?php

namespace App\Http\Controllers\Site;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Service;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create(Request $request): View
    {
        $site = SiteContent::settings();

        $confirmedId = $request->session()->get('appointment_confirmed');

        if (is_numeric($confirmedId)) {
            $appointment = Appointment::query()->with('service')->find((int) $confirmedId);

            if ($appointment instanceof Appointment) {
                $message = 'Hola, acabo de enviar una solicitud de cita para '.$appointment->pet_name
                    .'. Mi nombre es '.$appointment->owner_name.'. ¿Me pueden confirmar, por favor?';

                return view('site.reservar.confirmacion', [
                    'site' => $site,
                    'appointment' => $appointment,
                    'whatsappUrl' => SiteContent::whatsappUrl($message, $site),
                ]);
            }
        }

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $serviceParam = $request->query('servicio');
        $selectedSlug = is_string($serviceParam) ? trim($serviceParam) : '';
        $selectedService = $selectedSlug === '' ? null : $services->firstWhere('slug', $selectedSlug);
        $selectedServiceId = $selectedService instanceof Service ? $selectedService->id : null;

        return view('site.reservar.create', [
            'site' => $site,
            'services' => $services,
            'selectedServiceId' => $selectedServiceId,
        ]);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appointment = Appointment::query()->create([
            'owner_name' => $validated['owner_name'],
            'owner_phone' => $validated['owner_phone'],
            'owner_email' => $validated['owner_email'] ?? null,
            'pet_name' => $validated['pet_name'],
            'pet_species' => $validated['pet_species'],
            'service_id' => $validated['service_id'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'] ?? null,
            'reason' => $validated['reason'] ?? null,
            'status' => AppointmentStatus::Pendiente,
        ]);

        return redirect()
            ->route('reservar.create')
            ->with('appointment_confirmed', $appointment->getKey());
    }
}
