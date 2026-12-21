@extends('layouts.landing')

@section('title', $post->title.' | '.$site['site_name'])
@section('meta_description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150))

@section('content')
    <div class="border-b border-aby-line bg-white">
        <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
            <nav class="text-sm text-aby-muted" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="hover:text-aby-primary">Inicio</a>
                <span class="mx-2 text-aby-line">/</span>
                <a href="{{ route('noticias.index') }}" class="hover:text-aby-primary">Noticias</a>
                <span class="mx-2 text-aby-line">/</span>
                <span class="text-aby-ink">{{ $post->category }}</span>
            </nav>
        </div>
    </div>

    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="flex flex-wrap items-center gap-2 text-xs text-aby-muted">
            <span class="rounded-full bg-aby-soft px-3 py-1 font-medium text-aby-primary">{{ $post->category }}</span>
            @if ($post->is_featured)
                <span class="rounded-full bg-amber-50 px-3 py-1 font-medium text-aby-accent">Destacada</span>
            @endif
            <span class="inline-flex items-center gap-1.5">
                <x-site.icon name="calendar" class="h-4 w-4" />
                {{ \App\Support\SiteContent::date($post->published_at) }}
            </span>
            @if ($post->teamMember)
                <span class="inline-flex items-center gap-1.5">
                    <x-site.icon name="user" class="h-4 w-4" />
                    Por {{ $post->teamMember->name }}
                </span>
            @endif
        </div>

        <h1 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-aby-ink sm:text-4xl">{{ $post->title }}</h1>

        @if ($post->excerpt)
            <p class="mt-4 text-lg leading-relaxed text-aby-muted">{{ $post->excerpt }}</p>
        @endif

        <x-site.media
            :path="$post->image_path"
            :label="$post->title"
            :alt="$post->title"
            icon="paw"
            icon-class="h-16 w-16"
            class="mt-8 h-64 w-full rounded-3xl border border-aby-line sm:h-96"
        />

        @php
            $paragraphs = \App\Support\SiteContent::paragraphs($post->content);
        @endphp

        <div class="mt-8 space-y-5 text-base leading-relaxed text-aby-ink">
            @forelse ($paragraphs as $paragraph)
                <p>{{ $paragraph }}</p>
            @empty
                <p>{{ $post->content }}</p>
            @endforelse
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-aby-line pt-8 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-aby-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-aby-primary-dark">
                <x-site.icon name="whatsapp" class="h-4 w-4" />
                Compartir por WhatsApp
            </a>
            <a href="{{ route('reservar.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-aby-line bg-white px-5 py-2.5 text-sm font-semibold text-aby-ink transition hover:border-aby-primary hover:text-aby-primary">
                Agendar una cita
                <x-site.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($post->teamMember)
            <div class="mt-10 flex flex-col gap-4 rounded-2xl border border-aby-line bg-white p-5 sm:flex-row sm:items-center">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full">
                    <x-site.media :path="$post->teamMember->photo_path" :label="$post->teamMember->name" :alt="$post->teamMember->name" initials class="h-16 w-16 rounded-full" />
                </div>
                <div>
                    <p class="text-xs font-medium text-aby-primary">Escrito por</p>
                    <p class="mt-0.5 font-display text-base font-semibold text-aby-ink">{{ $post->teamMember->name }}</p>
                    <p class="text-sm text-aby-muted">{{ $post->teamMember->role }}@if ($post->teamMember->specialty) · {{ $post->teamMember->specialty }}@endif</p>
                </div>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <div class="mt-14 border-t border-aby-line pt-10">
                <h2 class="font-display text-2xl font-semibold tracking-tight text-aby-ink">Noticias relacionadas</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedPost)
                        <a href="{{ route('noticias.show', ['slug' => $relatedPost->slug]) }}" class="group block">
                            <div class="overflow-hidden rounded-2xl border border-aby-line bg-white">
                                <x-site.media :path="$relatedPost->image_path" :label="$relatedPost->title" :alt="$relatedPost->title" icon="paw" class="h-36 w-full" />
                            </div>
                            <p class="mt-3 text-xs font-medium text-aby-primary">{{ $relatedPost->category }}</p>
                            <h3 class="mt-1 font-display text-base font-semibold leading-snug text-aby-ink group-hover:text-aby-primary">{{ $relatedPost->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
