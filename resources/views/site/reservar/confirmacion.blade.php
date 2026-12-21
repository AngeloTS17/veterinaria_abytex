@extends('layouts.landing')

@section('title', 'Solicitud de cita recibida | '.$site['site_name'])
@section('meta_description', 'Tu solicitud de cita fue recibida. Te contactaremos para confirmar el horario.')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="rounded-3xl border border-aby-line bg-white p-6 sm:p-10">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                <x-site.icon name="check" class="h-7 w-7" />
            </span>

            <h1 class="mt-5 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">¡Solicitud recibida!</h1>
            <p class="mt-3 text-base leading-relaxed text-aby-muted">
                Gracias, {{ $appointment->owner_name }}. Registramos tu solicitud de cita para <span class="font-medium text-aby-ink">{{ $appointment->pet_name }}</span>. Nuestro equipo te contactará para confirmar el horario.
            </p>

            <dl class="mt-7 grid gap-4 rounded-2xl border border-aby-line bg-aby-bg p-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-aby-muted">Servicio solicitado</dt>
                    <dd class="mt-1 font-medium text-aby-ink">{{ $appointment->service?->name ?? 'Por definir' }}</dd>
                </div>
                <div>
                    <dt class="text-aby-muted">Estado</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-aby-accent">{{ $appointment->status->label() }}</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-aby-muted">Fecha preferida</dt>
                    <dd class="mt-1 font-medium text-aby-ink">{{ \App\Support\SiteContent::date($appointment->preferred_date) }}</dd>
                </div>
                <div>
                    <dt class="text-aby-muted">Hora preferida</dt>
                    <dd class="mt-1 font-medium text-aby-ink">{{ $appointment->preferred_time ? substr($appointment->preferred_time, 0, 5) : 'Por coordinar' }}</dd>
                </div>
                <div>
                    <dt class="text-aby-muted">Teléfono de contacto</dt>
                    <dd class="mt-1 font-medium text-aby-ink">{{ $appointment->owner_phone }}</dd>
                </div>
                <div>
                    <dt class="text-aby-muted">Mascota</dt>
                    <dd class="mt-1 font-medium text-aby-ink">{{ $appointment->pet_name }} ({{ $appointment->pet_species?->label() ?? 'Mascota' }})</dd>
                </div>
            </dl>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-aby-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                    <x-site.icon name="whatsapp" class="h-4 w-4" />
                    Confirmar por WhatsApp
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-full border border-aby-line bg-white px-6 py-3 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                    Volver al inicio
                </a>
            </div>

            <p class="mt-5 text-xs leading-relaxed text-aby-muted">
                Si tu mascota presenta una urgencia, no esperes la confirmación: llámanos al {{ $site['emergency_phone'] }}.
            </p>
        </div>
    </section>
@endsection
