@extends('layouts.landing')

@section('title', 'Noticias y consejos | '.$site['site_name'])
@section('meta_description', 'Novedades de la clínica, campañas de salud y consejos prácticos para el cuidado de perros y gatos.')

@section('content')
    <section class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">Noticias</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-semibold tracking-tight text-aby-ink sm:text-4xl">Noticias y consejos</h1>
            <p class="mt-3 max-w-2xl text-aby-muted">Artículos escritos por nuestro equipo para acompañar la salud y el bienestar de tu mascota.</p>

            @if (count($categories) > 0)
                <div class="mt-7 flex flex-wrap gap-2">
                    <a
                        href="{{ route('noticias.index') }}"
                        @class([
                            'rounded-full border px-4 py-2 text-sm font-medium transition',
                            'border-aby-primary bg-aby-primary text-white' => $selectedCategory === '',
                            'border-aby-line bg-white text-aby-ink hover:border-aby-primary hover:text-aby-primary' => $selectedCategory !== '',
                        ])
                    >Todas</a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('noticias.index', ['category' => $category]) }}"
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
        @if ($featured)
            <article class="grid gap-8 overflow-hidden rounded-2xl border border-aby-line bg-white p-5 sm:p-6 lg:grid-cols-2 lg:items-center lg:gap-10 lg:p-8">
                <a href="{{ route('noticias.show', ['slug' => $featured->slug]) }}" class="block overflow-hidden rounded-2xl border border-aby-line">
                    <x-site.media :path="$featured->image_path" :label="$featured->title" :alt="$featured->title" icon="paw" class="h-64 w-full sm:h-80" />
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-aby-muted">
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-medium text-aby-accent">Destacada</span>
                        <span class="rounded-full bg-aby-soft px-2.5 py-1 font-medium text-aby-primary">{{ $featured->category }}</span>
                        <span class="inline-flex items-center gap-1">
                            <x-site.icon name="calendar" class="h-3.5 w-3.5" />
                            {{ \App\Support\SiteContent::date($featured->published_at) }}
                        </span>
                    </div>
                    <h2 class="mt-4 font-display text-2xl font-semibold leading-tight tracking-tight text-aby-ink sm:text-3xl">
                        <a href="{{ route('noticias.show', ['slug' => $featured->slug]) }}" class="hover:text-aby-primary">{{ $featured->title }}</a>
                    </h2>
                    @if ($featured->excerpt)
                        <p class="mt-3 text-base leading-relaxed text-aby-muted">{{ $featured->excerpt }}</p>
                    @endif
                    <a href="{{ route('noticias.show', ['slug' => $featured->slug]) }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                        Leer noticia
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </article>
        @endif

        <div class="mt-12 flex items-center justify-between gap-4">
            <h2 class="font-display text-2xl font-semibold tracking-tight text-aby-ink">
                {{ $selectedCategory !== '' ? 'Noticias de '.$selectedCategory : 'Últimas publicaciones' }}
            </h2>
            @if ($selectedCategory !== '')
                <a href="{{ route('noticias.index') }}" class="text-sm font-semibold text-aby-primary hover:text-aby-primary-dark">Ver todas</a>
            @endif
        </div>

        @if ($posts->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-aby-line bg-white px-6 py-12 text-center">
                <p class="font-display text-lg font-semibold text-aby-ink">Aún no hay noticias en esta categoría</p>
                <p class="mt-2 text-sm text-aby-muted">Muy pronto compartiremos nuevas recomendaciones y novedades.</p>
            </div>
        @else
            <div class="mt-6 grid gap-10 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="flex flex-col">
                        <a href="{{ route('noticias.show', ['slug' => $post->slug]) }}" class="block overflow-hidden rounded-2xl border border-aby-line bg-white">
                            <x-site.media :path="$post->image_path" :label="$post->title" :alt="$post->title" icon="paw" class="h-48 w-full" />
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
                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-aby-muted">{{ $post->excerpt }}</p>
                        @endif
                        <a href="{{ route('noticias.show', ['slug' => $post->slug]) }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-aby-primary transition hover:text-aby-primary-dark">
                            Leer noticia
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
