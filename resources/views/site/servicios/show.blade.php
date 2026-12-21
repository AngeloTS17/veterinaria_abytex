@extends('layouts.landing')

@section('title', $service->name.' | '.$site['site_name'])
@section('meta_description', $service->short_description)

@section('content')
    <div class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <a href="{{ route('servicios.index') }}" class="hover:text-aby-primary">Servicios</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">{{ $service->name }}</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-aby-soft px-3 py-1 text-xs font-medium text-aby-primary">{{ $service->category }}</span>
                    @if ($service->is_featured)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-aby-accent">Servicio destacado</span>
                    @endif
                </div>

                <div class="mt-5 flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                        <x-site.icon :name="$service->icon ?: 'stethoscope'" class="h-7 w-7" />
                    </span>
                    <h1 class="font-display text-3xl font-semibold leading-tight tracking-tight text-aby-ink sm:text-4xl">{{ $service->name }}</h1>
                </div>

                <p class="mt-5 text-lg leading-relaxed text-aby-muted">{{ $service->short_description }}</p>

                <x-site.media
                    :path="$service->image_path"
                    :label="$service->name"
                    :alt="$service->name"
                    :icon="$service->icon ?: 'stethoscope'"
                    icon-class="h-16 w-16"
                    class="mt-8 h-64 w-full rounded-2xl border border-aby-line sm:h-80"
                />

                @if ($service->description)
                    <div class="mt-8 space-y-4 text-base leading-relaxed text-aby-ink">
                        @foreach (\App\Support\SiteContent::paragraphs($service->description) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-2xl border border-aby-line bg-white p-6 sm:p-7">
                    <p class="text-sm text-aby-muted">Precio referencial</p>
                    <p class="mt-1 font-display text-3xl font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($service->price) }}</p>

                    @if ($service->duration_minutes !== null)
                        <p class="mt-3 inline-flex items-center gap-2 text-sm text-aby-muted">
                            <x-site.icon name="clock" class="h-4 w-4 text-aby-primary" />
                            Duración aproximada: {{ $service->duration_minutes }} minutos
                        </p>
                    @endif

                    <div class="mt-6 flex flex-col gap-3">
                        <a href="{{ route('reservar.create', ['servicio' => $service->slug]) }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-aby-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                            <x-site.icon name="calendar" class="h-4 w-4" />
                            Reservar este servicio
                        </a>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full border border-aby-line bg-white px-5 py-3 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                            <x-site.icon name="whatsapp" class="h-4 w-4" />
                            Preguntar por WhatsApp
                        </a>
                    </div>

                    <div class="mt-6 border-t border-aby-line pt-5 text-sm text-aby-muted">
                        <p class="flex gap-2">
                            <x-site.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            {{ $site['address'] }}
                        </p>
                        <p class="mt-2 flex gap-2">
                            <x-site.icon name="ambulance" class="mt-0.5 h-4 w-4 shrink-0 text-aby-accent" />
                            Urgencias 24 h: {{ $site['emergency_phone'] }}
                        </p>
                    </div>
                </div>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-16 border-t border-aby-line pt-10">
                <h2 class="font-display text-2xl font-semibold tracking-tight text-aby-ink">Servicios relacionados</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedService)
                        <a href="{{ route('servicios.show', ['slug' => $relatedService->slug]) }}" class="group flex items-start gap-4 rounded-2xl border border-aby-line bg-white p-5 transition hover:border-aby-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                                <x-site.icon :name="$relatedService->icon ?: 'stethoscope'" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block font-display text-base font-semibold text-aby-ink group-hover:text-aby-primary">{{ $relatedService->name }}</span>
                                <span class="mt-1 block text-sm text-aby-muted">{{ \App\Support\SiteContent::price($relatedService->price) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
