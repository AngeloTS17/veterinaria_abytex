@extends('layouts.landing')

@section('title', 'Tienda y farmacia veterinaria | '.$site['site_name'])
@section('meta_description', 'Alimentos, medicamentos y accesorios para perros y gatos. Pide tus productos por WhatsApp con entrega en Lima.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Tienda</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Tienda y farmacia veterinaria</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Productos recomendados por nuestro equipo. Consulta disponibilidad y pide directamente por WhatsApp.</p>

            <form method="GET" action="{{ route('tienda.index') }}" class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                @if ($selectedCategory !== '')
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <label for="product-search" class="sr-only">Buscar productos</label>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-aby-muted">
                        <x-site.icon name="search" class="h-4 w-4" />
                    </span>
                    <input
                        id="product-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Buscar alimento, antipulgas, accesorio..."
                        class="w-full rounded-full border border-aby-line bg-white py-2.5 pl-10 pr-4 text-sm text-aby-ink placeholder:text-slate-400 focus:border-aby-primary focus:outline-none focus:ring-2 focus:ring-aby-primary/15"
                    >
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                    Buscar
                </button>
                @if ($search !== '' || $selectedCategory !== '')
                    <a href="{{ route('tienda.index') }}" class="inline-flex items-center justify-center rounded-full border border-aby-line px-5 py-2.5 text-sm font-medium text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                        Limpiar filtros
                    </a>
                @endif
            </form>

            @if (count($categories) > 0)
                <div class="mt-5 flex flex-wrap gap-2">
                    <a
                        href="{{ route('tienda.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                        @class([
                            'rounded-full border px-4 py-2 text-sm font-medium transition',
                            'border-aby-primary bg-aby-primary text-white' => $selectedCategory === '',
                            'border-aby-line bg-white text-aby-ink hover:border-aby-primary hover:text-aby-primary' => $selectedCategory !== '',
                        ])
                    >Todos</a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('tienda.index', array_filter(['category' => $category, 'q' => $search !== '' ? $search : null])) }}"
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
        @if ($products->isEmpty())
            <div class="rounded-2xl border border-dashed border-aby-line bg-white px-6 py-12 text-center">
                <p class="font-display text-lg font-semibold text-aby-ink">No encontramos productos con esos filtros</p>
                <p class="mt-2 text-sm text-aby-muted">Prueba con otro término de búsqueda o revisa todas las categorías.</p>
                <a href="{{ route('tienda.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                    Ver toda la tienda
                </a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    @php
                        $productWhatsappUrl = \App\Support\SiteContent::whatsappUrl(
                            'Hola, quiero pedir "'.$product->name.'" ('.\App\Support\SiteContent::price($product->price).'). ¿Está disponible?',
                            $site,
                        );
                    @endphp
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-aby-line bg-white">
                        <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="block">
                            <x-site.media :path="$product->image_path" :label="$product->name" :alt="$product->name" icon="paw" class="h-52 w-full" />
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-medium text-aby-primary">{{ $product->category }}</p>
                                @if ($product->is_featured)
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-aby-accent">Destacado</span>
                                @endif
                            </div>
                            <h2 class="mt-1.5 font-display text-lg font-semibold leading-snug text-aby-ink">
                                <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="hover:text-aby-primary">{{ $product->name }}</a>
                            </h2>
                            @if ($product->short_description)
                                <p class="mt-2 text-sm leading-relaxed text-aby-muted">{{ $product->short_description }}</p>
                            @endif

                            <div class="mt-4 flex items-center justify-between gap-3">
                                <span class="font-display text-xl font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($product->price) }}</span>
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-medium',
                                    'bg-aby-soft text-aby-primary' => $product->stock > 0,
                                    'bg-amber-50 text-aby-accent' => $product->stock <= 0,
                                ])>
                                    {{ $product->stock > 0 ? 'Disponible: '.$product->stock : 'Agotado temporalmente' }}
                                </span>
                            </div>

                            <div class="mt-5 flex flex-1 items-end gap-2">
                                <a href="{{ route('tienda.show', ['slug' => $product->slug]) }}" class="inline-flex flex-1 items-center justify-center rounded-full border border-aby-line px-4 py-2.5 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                                    Ver detalle
                                </a>
                                <a href="{{ $productWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-aby-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                                    <x-site.icon name="whatsapp" class="h-4 w-4" />
                                    Pedir por WhatsApp
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
