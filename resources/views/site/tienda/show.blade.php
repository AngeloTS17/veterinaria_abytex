@extends('layouts.landing')

@section('title', $product->name.' | '.$site['site_name'])
@section('meta_description', $product->short_description ?: 'Producto disponible en la tienda veterinaria de '.$site['site_name'].'.')

@section('content')
    <div class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <a href="{{ route('tienda.index') }}" class="hover:text-aby-primary">Tienda</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
            <div>
                <x-site.media
                    :path="$product->image_path"
                    :label="$product->name"
                    :alt="$product->name"
                    icon="paw"
                    icon-class="h-16 w-16"
                    class="h-80 w-full rounded-3xl border border-aby-line sm:h-[420px]"
                />
            </div>

            <div>
                <span class="inline-flex rounded-full bg-aby-soft px-3 py-1 text-xs font-medium text-aby-primary">{{ $product->category }}</span>
                <h1 class="mt-4 font-display text-3xl font-semibold leading-tight tracking-tight text-aby-ink sm:text-4xl">{{ $product->name }}</h1>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <p class="font-display text-3xl font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($product->price) }}</p>
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-medium',
                        'bg-aby-soft text-aby-primary' => $product->stock > 0,
                        'bg-amber-50 text-aby-accent' => $product->stock <= 0,
                    ])>
                        <x-site.icon :name="$product->stock > 0 ? 'check' : 'alert'" class="h-4 w-4" />
                        {{ $product->stock > 0 ? 'Disponible: '.$product->stock.' unidades' : 'Agotado temporalmente' }}
                    </span>
                </div>

                @if ($product->short_description)
                    <p class="mt-5 text-base leading-relaxed text-aby-muted">{{ $product->short_description }}</p>
                @else
                    <p class="mt-5 text-base leading-relaxed text-aby-muted">Consulta disponibilidad y detalles de este producto con nuestro equipo por WhatsApp.</p>
                @endif

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-aby-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                        <x-site.icon name="whatsapp" class="h-4 w-4" />
                        Pedir por WhatsApp
                    </a>
                    <a href="{{ route('tienda.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-aby-line bg-white px-6 py-3 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                        Seguir viendo la tienda
                    </a>
                </div>

                <div class="mt-8 rounded-2xl border border-aby-line bg-white p-5 text-sm text-aby-muted">
                    <p class="flex gap-2.5">
                        <x-site.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                        Recoge tu pedido en {{ $site['address'] }} o coordina la entrega por WhatsApp.
                    </p>
                    <p class="mt-2.5 flex gap-2.5">
                        <x-site.icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                        Pedidos atendidos en horario de tienda. Confirmamos stock antes de cerrar la compra.
                    </p>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-16 border-t border-aby-line pt-10">
                <h2 class="font-display text-2xl font-semibold tracking-tight text-aby-ink">Productos relacionados</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedProduct)
                        <a href="{{ route('tienda.show', ['slug' => $relatedProduct->slug]) }}" class="group overflow-hidden rounded-2xl border border-aby-line bg-white transition hover:border-aby-primary">
                            <x-site.media :path="$relatedProduct->image_path" :label="$relatedProduct->name" :alt="$relatedProduct->name" icon="paw" class="h-40 w-full" />
                            <div class="p-5">
                                <p class="text-xs font-medium text-aby-primary">{{ $relatedProduct->category }}</p>
                                <h3 class="mt-1.5 font-display text-base font-semibold text-aby-ink group-hover:text-aby-primary">{{ $relatedProduct->name }}</h3>
                                <p class="mt-2 font-display text-lg font-semibold text-aby-ink">{{ \App\Support\SiteContent::price($relatedProduct->price) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
