@extends('layouts.landing')

@section('title', 'Servicios veterinarios | '.$site['site_name'])
@section('meta_description', 'Consulta nuestro catálogo de servicios veterinarios: consultas, vacunas, desparasitación, peluquería, cirugías y emergencias en Lima.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Servicios</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Servicios veterinarios</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Elige el cuidado que tu mascota necesita. Los precios son referenciales y se confirman durante la evaluación.</p>

            @if (count($categories) > 0)
                <div class="mt-7 flex flex-wrap gap-2">
                    <a
                        href="{{ route('servicios.index') }}"
                        @class([
                            'rounded-full border px-4 py-2 text-sm font-medium transition',
                            'border-aby-primary bg-aby-primary text-white' => $selectedCategory === '',
                            'border-aby-line bg-white text-aby-ink hover:border-aby-primary hover:text-aby-primary' => $selectedCategory !== '',
                        ])
                    >Todos</a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('servicios.index', ['category' => $category]) }}"
                            @class([
                                'rounded-full border px-4 py-2 text-sm font-medium transition',
                                'border-aby-primary bg-aby-primary text-white' => $selectedCategory === $category,
                                'border-aby-line bg-white text-aby-ink hover:border-aby-primary hover:text-aby-primary' => $selectedCategory !== $category,
                            ])
                        >{{ $category }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        @if ($services->isEmpty())
            <div class="rounded-2xl border border-dashed border-aby-line bg-white px-6 py-12 text-center">
                <p class="font-display text-lg font-semibold text-aby-ink">No encontramos servicios en esta categoría</p>
                <p class="mt-2 text-sm text-aby-muted">Prueba con otra categoría o contáctanos para orientarte.</p>
                <a href="{{ route('servicios.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                    Ver todos los servicios
                </a>
            </div>
        @else
            <div class="overflow-hidden rounded-2xl border border-aby-line bg-white">
                @foreach ($services as $service)
                    <article class="grid gap-4 border-b border-aby-line p-5 last:border-b-0 sm:grid-cols-[auto_1fr_auto_auto] sm:items-center sm:gap-6 sm:p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                            <x-site.icon :name="$service->icon ?: 'stethoscope'" class="h-6 w-6" />
                        </span>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-lg font-semibold text-aby-ink">
                                    <a href="{{ route('servicios.show', ['slug' => $service->slug]) }}" class="hover:text-aby-primary">{{ $service->name }}</a>
                                </h2>
                                <span class="rounded-full bg-aby-bg px-2.5 py-0.5 text-xs font-medium text-aby-muted">{{ $service->category }}</span>
                                @if ($service->is_featured)
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-aby-accent">Destacado</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-aby-muted">{{ $service->short_description }}</p>
                        </div>

                        <div class="text-sm text-aby-muted sm:text-right">
                            @if ($service->duration_minutes !== null)
                                <span class="inline-flex items-center gap-1.5">
                                    <x-site.icon name="clock" class="h-4 w-4" />
                                    {{ $service->duration_minutes }} min
                                </span>
                            @endif
                        </div>

                        <div class="sm:min-w-32 sm:text-right">
                            <p class="font-display text-base font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($service->price) }}</p>
                            <a href="{{ route('servicios.show', ['slug' => $service->slug]) }}" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-aby-primary hover:text-aby-primary-dark">
                                Ver detalle
                                <x-site.icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-2xl border border-aby-line bg-white p-6 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-display text-lg font-semibold text-aby-ink">¿No sabes qué servicio necesita tu mascota?</h2>
                <p class="mt-1 text-sm text-aby-muted">Escríbenos y te ayudamos a elegir la mejor opción.</p>
            </div>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                <x-site.icon name="whatsapp" class="h-4 w-4" />
                Consultar por WhatsApp
            </a>
        </div>
    </section>
@endsection
