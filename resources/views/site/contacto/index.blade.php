@extends('layouts.landing')

@section('title', 'Contacto y ubicación | '.$site['site_name'])
@section('meta_description', 'Visítanos en '.$site['address'].'. Escríbenos por WhatsApp, llama a nuestra línea de atención o agenda tu cita en línea.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Contacto</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Contacto y ubicación</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Estamos en Surco, Lima. Escríbenos, llámanos o agenda una cita en línea para tu mascota.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="space-y-5">
                <div class="flex gap-4 rounded-2xl border border-aby-line bg-white p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                        <x-site.icon name="map-pin" class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-aby-ink">Dirección</h2>
                        <p class="mt-1 text-sm leading-relaxed text-aby-muted">{{ $site['address'] }}</p>
                    </div>
                </div>

                <div class="flex gap-4 rounded-2xl border border-aby-line bg-white p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                        <x-site.icon name="phone" class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-aby-ink">Teléfonos</h2>
                        <p class="mt-1 text-sm text-aby-muted">
                            Atención general:
                            <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="font-medium text-aby-ink hover:text-aby-primary">{{ $site['phone'] }}</a>
                        </p>
                        <p class="mt-1 text-sm text-aby-muted">
                            Urgencias 24 h:
                            <a href="tel:{{ preg_replace('/\s+/', '', $site['emergency_phone']) }}" class="font-medium text-aby-accent hover:text-aby-primary">{{ $site['emergency_phone'] }}</a>
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 rounded-2xl border border-aby-line bg-white p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                        <x-site.icon name="mail" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-display text-base font-semibold text-aby-ink">Correo electrónico</h2>
                        <p class="mt-1 break-all text-sm text-aby-muted">
                            <a href="mailto:{{ $site['email'] }}" class="hover:text-aby-primary">{{ $site['email'] }}</a>
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 rounded-2xl border border-aby-line bg-white p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                        <x-site.icon name="clock" class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-aby-ink">Horario de atención</h2>
                        <div class="mt-1 space-y-0.5 text-sm text-aby-muted">
                            @foreach (\App\Support\SiteContent::lines($site['schedule']) as $line)
                                <p>{{ $line }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if (! empty($site['facebook']) || ! empty($site['instagram']) || ! empty($site['tiktok']))
                    <div class="rounded-2xl border border-aby-line bg-white p-5">
                        <h2 class="font-display text-base font-semibold text-aby-ink">Síguenos en redes sociales</h2>
                        <div class="mt-3 flex flex-wrap gap-3">
                            @if (! empty($site['facebook']))
                                <a href="{{ $site['facebook'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-aby-line px-4 py-2 text-sm font-medium text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                    <x-site.icon name="facebook" class="h-4 w-4" />
                                    Facebook
                                </a>
                            @endif
                            @if (! empty($site['instagram']))
                                <a href="{{ $site['instagram'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-aby-line px-4 py-2 text-sm font-medium text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                    <x-site.icon name="instagram" class="h-4 w-4" />
                                    Instagram
                                </a>
                            @endif
                            @if (! empty($site['tiktok']))
                                <a href="{{ $site['tiktok'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-aby-line px-4 py-2 text-sm font-medium text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                    <x-site.icon name="tiktok" class="h-4 w-4" />
                                    TikTok
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-aby-line bg-white p-6">
                    <h2 class="font-display text-xl font-semibold text-aby-ink">Escríbenos o agenda tu cita</h2>
                    <p class="mt-2 text-sm leading-relaxed text-aby-muted">Atendemos consultas generales, vacunación, cirugías y emergencias las 24 horas. Elige el canal que prefieras.</p>
                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-aby-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                            <x-site.icon name="whatsapp" class="h-4 w-4" />
                            Escribir por WhatsApp
                        </a>
                        <a href="{{ route('reservar.create') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-full border border-aby-line bg-white px-5 py-3 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                            <x-site.icon name="calendar" class="h-4 w-4" />
                            Agendar cita
                        </a>
                    </div>
                </div>

                @if (! empty($site['maps_embed']))
                    <div class="overflow-hidden rounded-2xl border border-aby-line bg-white">
                        <iframe
                            src="{{ $site['maps_embed'] }}"
                            title="Mapa de ubicación de {{ $site['site_name'] }}"
                            class="h-80 w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
