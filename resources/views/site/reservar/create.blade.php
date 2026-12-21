@extends('layouts.landing')

@section('title', 'Agendar una cita | '.$site['site_name'])
@section('meta_description', 'Solicita una cita veterinaria en línea para tu perro o gato. Te confirmaremos el horario por WhatsApp o teléfono.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Reservar cita</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Agenda una cita</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Completa el formulario y te contactaremos para confirmar el horario. Si es una urgencia, llámanos directamente.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-8">
                <div class="rounded-2xl border border-aby-line bg-white p-5 sm:p-8">
                    @include('site.partials.reservation-form', [
                        'site' => $site,
                        'services' => $services,
                        'selectedServiceId' => $selectedServiceId,
                    ])
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-2xl border border-aby-line bg-white p-6">
                    <h2 class="font-display text-lg font-semibold text-aby-ink">Atención y urgencias</h2>
                    <ul class="mt-4 space-y-4 text-sm">
                        <li class="flex gap-3">
                            <x-site.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <span class="text-aby-muted">{{ $site['address'] }}</span>
                        </li>
                        <li class="flex gap-3">
                            <x-site.icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <span class="text-aby-muted">
                                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="font-medium text-aby-ink hover:text-aby-primary">{{ $site['phone'] }}</a>
                            </span>
                        </li>
                        <li class="flex gap-3">
                            <x-site.icon name="ambulance" class="mt-0.5 h-4 w-4 shrink-0 text-aby-accent" />
                            <span class="text-aby-muted">
                                Urgencias 24 h:
                                <a href="tel:{{ preg_replace('/\s+/', '', $site['emergency_phone']) }}" class="font-medium text-aby-accent hover:text-aby-primary">{{ $site['emergency_phone'] }}</a>
                            </span>
                        </li>
                        <li class="flex gap-3">
                            <x-site.icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <span class="space-y-0.5 text-aby-muted">
                                @foreach (\App\Support\SiteContent::lines($site['schedule']) as $line)
                                    <span class="block">{{ $line }}</span>
                                @endforeach
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="mt-6 rounded-2xl border border-aby-line bg-aby-soft p-6 text-sm leading-relaxed text-aby-muted">
                    <p class="font-medium text-aby-ink">¿Prefieres escribirnos?</p>
                    <p class="mt-1.5">Si tienes dudas antes de reservar, escríbenos por WhatsApp y una persona del equipo te responderá en horario de atención.</p>
                    <a href="{{ \App\Support\SiteContent::whatsappUrl('Hola, tengo una consulta antes de agendar una cita.', $site) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2.5 text-sm font-semibold text-aby-primary transition hover:bg-aby-bg">
                        <x-site.icon name="whatsapp" class="h-4 w-4" />
                        Escribir por WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
