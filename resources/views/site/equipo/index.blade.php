@extends('layouts.landing')

@section('title', 'Nuestro equipo veterinario | '.$site['site_name'])
@section('meta_description', 'Conoce al equipo de veterinarios de '.$site['site_name'].': experiencia clínica, cirugía, dermatología y trato cercano para perros y gatos.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Equipo</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Nuestro equipo veterinario</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Profesionales dedicados al cuidado integral de perros y gatos, con formación continua y una mirada cercana a cada familia.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        @if ($teamMembers->isEmpty())
            <div class="rounded-2xl border border-dashed border-aby-line bg-white px-6 py-12 text-center">
                <p class="font-display text-lg font-semibold text-aby-ink">Estamos presentando a nuestro equipo</p>
                <p class="mt-2 text-sm text-aby-muted">Muy pronto podrás conocer a los veterinarios que cuidan de tu mascota.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($teamMembers as $member)
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-aby-line bg-white">
                        <x-site.media :path="$member->photo_path" :label="$member->name" :alt="$member->name" initials class="h-64 w-full" />
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="font-display text-xl font-semibold text-aby-ink">{{ $member->name }}</h2>
                            <p class="mt-1 text-sm font-medium text-aby-primary">{{ $member->role }}</p>
                            @if ($member->specialty)
                                <p class="mt-1 text-sm text-aby-muted">{{ $member->specialty }}</p>
                            @endif
                            @if ($member->license_number)
                                <p class="mt-2 text-xs font-medium text-aby-muted">{{ $member->license_number }}</p>
                            @endif
                            @if ($member->bio)
                                <p class="mt-4 flex-1 text-sm leading-relaxed text-aby-muted">{{ $member->bio }}</p>
                            @endif
                            <a href="{{ route('reservar.create') }}" class="mt-6 inline-flex items-center justify-center gap-2 rounded-full border border-aby-line px-4 py-2.5 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                Agendar cita
                                <x-site.icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-12 flex flex-col items-start justify-between gap-4 rounded-2xl border border-aby-line bg-white p-6 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-display text-lg font-semibold text-aby-ink">¿Quieres que tu mascota sea atendida por nuestro equipo?</h2>
                <p class="mt-1 text-sm text-aby-muted">Agenda una cita en línea o escríbenos por WhatsApp.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('reservar.create') }}" class="inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                    Agendar cita
                </a>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-aby-line bg-white px-5 py-2.5 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                    <x-site.icon name="whatsapp" class="h-4 w-4" />
                    WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
