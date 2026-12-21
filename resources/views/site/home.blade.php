@extends('layouts.landing')

@section('content')
    <section class="border-b border-aby-line bg-aby-bg">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:gap-10 lg:px-8 lg:py-24">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-full border border-aby-line bg-white px-3.5 py-1.5 text-sm font-medium text-aby-primary">
                    <x-site.icon name="heart-pulse" class="h-4 w-4" />
                    {{ $site['tagline'] }}
                </p>

                <h1 class="mt-6 font-display text-4xl font-semibold leading-tight tracking-tight text-aby-ink sm:text-5xl">
                    {{ $site['hero_title'] }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-aby-muted sm:text-lg">
                    {{ $site['hero_subtitle'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('reservar.create') }}" class="inline-flex items-center gap-2 rounded-full bg-aby-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                        Agendar cita
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('servicios.index') }}" class="inline-flex items-center gap-2 rounded-full border border-aby-line bg-white px-6 py-3 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                        Ver servicios
                    </a>
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-aby-line pt-6">
                    <div>
                        <dt class="text-xs text-aby-muted sm:text-sm">Mascotas atendidas</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-aby-ink">+{{ number_format((int) $site['hero_stat_pets']) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-aby-muted sm:text-sm">Años de experiencia</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-aby-ink">{{ $site['hero_stat_years'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-aby-muted sm:text-sm">Veterinarios</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-aby-ink">{{ $site['hero_stat_doctors'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="relative lg:col-span-5">
                <x-site.media
                    :path="$site['hero_image_path']"
                    :label="$site['site_name']"
                    :alt="'Instalaciones de '.$site['site_name']"
                    icon="paw"
                    icon-class="h-16 w-16"
                    class="h-[340px] w-full rounded-3xl border border-aby-line sm:h-[420px]"
                />

                <div class="absolute bottom-4 left-4 right-4 rounded-2xl border border-aby-line bg-white p-4 shadow-sm sm:left-6 sm:right-auto sm:max-w-xs">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                            <x-site.icon name="paw" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="font-display text-lg font-semibold leading-none text-aby-ink">+{{ number_format((int) $site['hero_stat_pets']) }} mascotas</p>
                            <p class="mt-1 text-xs text-aby-muted">atendidas con cariño y atención cercana</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-aby-line bg-white">
            <div class="mx-auto grid max-w-6xl gap-4 px-4 py-5 text-sm sm:grid-cols-3 sm:px-6 lg:px-8">
                <div class="flex items-start gap-3">
                    <x-site.icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                    <div class="text-aby-muted">
                        @foreach (\App\Support\SiteContent::lines($site['schedule']) as $line)
                            <p>{{ $line }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <x-site.icon name="ambulance" class="mt-0.5 h-4 w-4 shrink-0 text-aby-accent" />
                    <p class="text-aby-muted">
                        Urgencias 24 horas:
                        <a href="tel:{{ preg_replace('/\s+/', '', $site['emergency_phone']) }}" class="font-semibold text-aby-ink hover:text-aby-primary">{{ $site['emergency_phone'] }}</a>
                    </p>
                </div>
                <div class="flex items-start gap-3">
                    <x-site.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                    <p class="text-aby-muted">{{ $site['address'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Servicios para cuidar a tu mascota</h2>
                <p class="mt-3 text-aby-muted">Consultas, prevención y procedimientos con precios claros y acompañamiento en cada etapa.</p>
            </div>
            <a href="{{ route('servicios.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                Ver todos los servicios
                <x-site.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($featuredServices->isEmpty())
            <p class="mt-10 rounded-2xl border border-dashed border-aby-line bg-white px-6 py-10 text-center text-sm text-aby-muted">
                Estamos actualizando nuestro catálogo de servicios. Escríbenos por WhatsApp para orientarte.
            </p>
        @else
            <div class="mt-10 overflow-hidden rounded-2xl border border-aby-line bg-white">
                @foreach ($featuredServices as $service)
                    <a href="{{ route('servicios.show', ['slug' => $service->slug]) }}" class="group grid gap-4 border-b border-aby-line p-5 transition last:border-b-0 hover:bg-aby-bg/60 sm:grid-cols-[auto_1fr_auto_auto] sm:items-center sm:gap-6 sm:p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                            <x-site.icon :name="$service->icon ?: 'stethoscope'" class="h-6 w-6" />
                        </span>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display text-lg font-semibold text-aby-ink group-hover:text-aby-primary">{{ $service->name }}</h3>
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

                        <div class="sm:min-w-28 sm:text-right">
                            <p class="font-display text-base font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($service->price) }}</p>
                            <span class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-aby-primary">
                                Ver detalle
                                <x-site.icon name="arrow-right" class="h-3.5 w-3.5" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="border-y border-aby-line bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="flex gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                    <x-site.icon name="heart-pulse" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="font-display text-base font-semibold text-aby-ink">Atención cercana</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-aby-muted">Escuchamos a tu familia y explicamos cada paso del cuidado de tu mascota.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                    <x-site.icon name="shield-check" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="font-display text-base font-semibold text-aby-ink">Precios claros</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-aby-muted">Conoce el costo referencial de cada servicio antes de agendar tu cita.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-aby-soft text-aby-primary">
                    <x-site.icon name="ambulance" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="font-display text-base font-semibold text-aby-ink">Urgencias 24 horas</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-aby-muted">Cuando cada minuto cuenta, llámanos al {{ $site['emergency_phone'] }} y te guiaremos.</p>
                </div>
            </div>
        </div>
    </section>

    @if ($teamMembers->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Nuestro equipo veterinario</h2>
                    <p class="mt-3 text-aby-muted">Profesionales que acompañan la salud de perros y gatos con experiencia y trato humano.</p>
                </div>
                <a href="{{ route('equipo.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                    Conocer al equipo
                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($teamMembers as $member)
                    <article class="overflow-hidden rounded-2xl border border-aby-line bg-white">
                        <x-site.media :path="$member->photo_path" :label="$member->name" :alt="$member->name" initials class="h-56 w-full" />
                        <div class="p-6">
                            <h3 class="font-display text-lg font-semibold text-aby-ink">{{ $member->name }}</h3>
                            <p class="mt-1 text-sm font-medium text-aby-primary">{{ $member->role }}</p>
                            @if ($member->specialty)
                                <p class="mt-1 text-sm text-aby-muted">{{ $member->specialty }}</p>
                            @endif
                            @if ($member->license_number)
                                <p class="mt-2 text-xs text-aby-muted">{{ $member->license_number }}</p>
                            @endif
                            @if ($member->bio)
                                <p class="mt-3 text-sm leading-relaxed text-aby-muted">{{ \Illuminate\Support\Str::limit($member->bio, 140) }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="border-y border-aby-line bg-aby-bg">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Tienda y farmacia veterinaria</h2>
                    <p class="mt-3 text-aby-muted">Alimentos, medicamentos y accesorios recomendados por nuestro equipo. Pide directo por WhatsApp.</p>
                </div>
                <a href="{{ route('tienda.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                    Ver tienda completa
                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($featuredProducts->isEmpty())
                <p class="mt-10 rounded-2xl border border-dashed border-aby-line bg-white px-6 py-10 text-center text-sm text-aby-muted">
                    Muy pronto tendremos nuevos productos disponibles.
                </p>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        @php
                            $productWhatsappUrl = \App\Support\SiteContent::whatsappUrl(
                                'Hola, quiero pedir "'.$product->name.'" ('.\App\Support\SiteContent::price($product->price).'). ¿Está disponible?',
                                $site,
                            );
                        @endphp
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-aby-line bg-white">
                            <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="block">
                                <x-site.media :path="$product->image_path" :label="$product->name" :alt="$product->name" icon="paw" class="h-44 w-full" />
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <p class="text-xs font-medium text-aby-primary">{{ $product->category }}</p>
                                <h3 class="mt-1.5 font-display text-base font-semibold leading-snug text-aby-ink">
                                    <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="hover:text-aby-primary">{{ $product->name }}</a>
                                </h3>
                                @if ($product->short_description)
                                    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-aby-muted">{{ $product->short_description }}</p>
                                @endif
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <span class="font-display text-lg font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($product->price) }}</span>
                                    <span class="text-xs font-medium {{ $product->stock > 0 ? 'text-aby-primary' : 'text-aby-accent' }}">
                                        {{ $product->stock > 0 ? 'Stock: '.$product->stock : 'Agotado' }}
                                    </span>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2 pt-1">
                                    <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="inline-flex flex-1 items-center justify-center rounded-full border border-aby-line px-3 py-2 text-xs font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                        Ver detalle
                                    </a>
                                    <a href="{{ $productWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full bg-aby-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-aby-primary-dark">
                                        <x-site.icon name="whatsapp" class="h-4 w-4" />
                                        Pedir por WhatsApp
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($news->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Noticias y consejos</h2>
                    <p class="mt-3 text-aby-muted">Novedades de la clínica, campañas y recomendaciones para el día a día de tu mascota.</p>
                </div>
                <a href="{{ route('noticias.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                    Ver todas las noticias
                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-10 grid gap-8 md:grid-cols-3">
                @foreach ($news as $post)
                    <article class="flex flex-col">
                        <a href="{{ route('noticias.show', ['slug' => $post->slug]) }}" class="block overflow-hidden rounded-2xl border border-aby-line bg-white">
                            <x-site.media :path="$post->image_path" :label="$post->title" :alt="$post->title" icon="paw" class="h-44 w-full" />
                        </a>
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-aby-muted">
                            <span class="rounded-full border border-aby-line bg-white px-2.5 py-1 font-medium text-aby-primary">{{ $post->category }}</span>
                            <span class="inline-flex items-center gap-1">
                                <x-site.icon name="calendar" class="h-3.5 w-3.5" />
                                {{ \App\Support\SiteContent::date($post->published_at) }}
                            </span>
                        </div>
                        <h3 class="mt-3 font-display text-lg font-semibold leading-snug text-aby-ink">
                            <a href="{{ route('noticias.show', ['slug' => $post->slug]) }}" class="hover:text-aby-primary">{{ $post->title }}</a>
                        </h3>
                        @if ($post->excerpt)
                            <p class="mt-2 text-sm leading-relaxed text-aby-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>
                        @endif
                        <a href="{{ route('noticias.show', ['slug' => $post->slug]) }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                            Leer noticia
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="border-y border-aby-line bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Lo que dicen las familias</h2>
                    <p class="mt-3 text-aby-muted">Experiencias de dueños que confían el cuidado de sus mascotas a nuestro equipo.</p>
                </div>

                <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="border-l-2 border-aby-primary/30 pl-5">
                            <div class="flex items-center gap-0.5" aria-label="Calificación de {{ $testimonial->rating }} de 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <x-site.icon
                                        name="star"
                                        class="h-4 w-4 {{ $i <= $testimonial->rating ? 'fill-aby-accent text-aby-accent' : 'text-aby-line' }}"
                                    />
                                @endfor
                            </div>
                            <blockquote class="mt-3 text-sm leading-relaxed text-aby-ink">“{{ $testimonial->comment }}”</blockquote>
                            <figcaption class="mt-4 text-sm">
                                <span class="font-semibold text-aby-ink">{{ $testimonial->client_name }}</span>
                                @if ($testimonial->pet_name)
                                    <span class="text-aby-muted">
                                        · Dueño(a) de {{ $testimonial->pet_name }}@if ($testimonial->pet_species) ({{ $testimonial->pet_species }})@endif
                                    </span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Preguntas frecuentes</h2>
                <p class="mx-auto mt-3 max-w-2xl text-aby-muted">Resolvemos las dudas más comunes antes de tu visita.</p>
            </div>

            <div class="mt-8 divide-y divide-aby-line rounded-2xl border border-aby-line bg-white px-5 sm:px-6">
                @foreach ($faqs as $faq)
                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-medium text-aby-ink">
                            <span>{{ $faq->question }}</span>
                            <x-site.icon name="chevron-down" class="h-5 w-5 shrink-0 text-aby-muted transition group-open:rotate-180" />
                        </summary>
                        <p class="mt-3 pr-8 text-sm leading-relaxed text-aby-muted">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    <section id="contacto" class="border-t border-aby-line bg-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:gap-14 lg:px-8 lg:py-20">
            <div>
                <h2 class="font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Estamos cerca para ayudarte</h2>
                <p class="mt-3 text-aby-muted">Escríbenos, visítanos o solicita tu cita. Te confirmaremos el horario lo antes posible.</p>

                <dl class="mt-8 space-y-5 text-sm">
                    <div class="flex gap-3">
                        <x-site.icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-aby-primary" />
                        <div>
                            <dt class="font-medium text-aby-ink">Dirección</dt>
                            <dd class="mt-0.5 text-aby-muted">{{ $site['address'] }}</dd>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-site.icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-aby-primary" />
                        <div>
                            <dt class="font-medium text-aby-ink">Teléfono</dt>
                            <dd class="mt-0.5">
                                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="text-aby-muted hover:text-aby-primary">{{ $site['phone'] }}</a>
                                <span class="block text-aby-muted">Urgencias 24 h: <a href="tel:{{ preg_replace('/\s+/', '', $site['emergency_phone']) }}" class="font-medium text-aby-ink hover:text-aby-primary">{{ $site['emergency_phone'] }}</a></span>
                            </dd>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-site.icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-aby-primary" />
                        <div>
                            <dt class="font-medium text-aby-ink">Correo</dt>
                            <dd class="mt-0.5"><a href="mailto:{{ $site['email'] }}" class="break-all text-aby-muted hover:text-aby-primary">{{ $site['email'] }}</a></dd>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-site.icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-aby-primary" />
                        <div>
                            <dt class="font-medium text-aby-ink">Horario de atención</dt>
                            <dd class="mt-0.5 space-y-0.5 text-aby-muted">
                                @foreach (\App\Support\SiteContent::lines($site['schedule']) as $line)
                                    <p>{{ $line }}</p>
                                @endforeach
                            </dd>
                        </div>
                    </div>
                </dl>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                        <x-site.icon name="whatsapp" class="h-4 w-4" />
                        Escríbenos por WhatsApp
                    </a>
                    <a href="{{ route('contacto.index') }}" class="inline-flex items-center gap-2 rounded-full border border-aby-line bg-white px-5 py-2.5 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                        Ver contacto y mapa
                    </a>
                </div>

                @if (! empty($site['maps_embed']))
                    <div class="mt-8 overflow-hidden rounded-2xl border border-aby-line">
                        <iframe
                            src="{{ $site['maps_embed'] }}"
                            title="Mapa de ubicación de {{ $site['site_name'] }}"
                            class="h-64 w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @endif
            </div>

            <div id="reserva" class="rounded-2xl border border-aby-line bg-aby-bg p-5 sm:p-8">
                <h3 class="font-display text-2xl font-semibold text-aby-ink">Reserva rápida</h3>
                <p class="mt-2 text-sm text-aby-muted">Completa tus datos y te confirmaremos la cita por WhatsApp o teléfono.</p>
                <div class="mt-6">
                    @include('site.partials.reservation-form', [
                        'site' => $site,
                        'services' => $services,
                        'selectedServiceId' => null,
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
