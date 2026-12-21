@php
    $site = $site ?? \App\Support\SiteContent::settings();
    $currentRoute = request()->route()?->getName() ?? '';
    $navLinks = [
        ['label' => 'Inicio', 'route' => 'home', 'active' => $currentRoute === 'home'],
        ['label' => 'Servicios', 'route' => 'servicios.index', 'active' => str_starts_with($currentRoute, 'servicios.')],
        ['label' => 'Tienda', 'route' => 'tienda.index', 'active' => str_starts_with($currentRoute, 'tienda.')],
        ['label' => 'Noticias', 'route' => 'noticias.index', 'active' => str_starts_with($currentRoute, 'noticias.')],
        ['label' => 'Equipo', 'route' => 'equipo.index', 'active' => str_starts_with($currentRoute, 'equipo.')],
        ['label' => 'Contacto', 'route' => 'contacto.index', 'active' => str_starts_with($currentRoute, 'contacto.')],
    ];
    $logoUrl = \App\Support\SiteContent::imageUrl($site['logo_path'] ?? null);
    $scheduleLines = \App\Support\SiteContent::lines($site['schedule'] ?? '');
    $floatingWhatsappUrl = $whatsappUrl ?? \App\Support\SiteContent::whatsappUrl(
        'Hola, quiero información sobre los servicios de '.($site['site_name'] ?? 'la veterinaria').'.',
        $site,
    );
    $socialLinks = [
        ['key' => 'facebook', 'label' => 'Facebook', 'icon' => 'facebook'],
        ['key' => 'instagram', 'label' => 'Instagram', 'icon' => 'instagram'],
        ['key' => 'tiktok', 'label' => 'TikTok', 'icon' => 'tiktok'],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $__env->yieldContent('title', $site['meta_title'] ?? $site['site_name']) }}</title>
        <meta name="description" content="{{ $__env->yieldContent('meta_description', $site['meta_description'] ?? $site['tagline']) }}">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-aby-bg font-body text-aby-ink antialiased">
        <header class="fixed inset-x-0 top-0 z-50 border-b border-aby-line/80 bg-aby-bg/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="{{ $site['site_name'] }} — Inicio">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $site['site_name'] }}" class="h-9 w-9 rounded-full object-cover">
                    @else
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-aby-primary text-white">
                            <x-site.icon name="paw" class="h-5 w-5" />
                        </span>
                    @endif
                    <span class="truncate font-display text-base font-semibold tracking-tight text-aby-ink">{{ $site['site_name'] }}</span>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-aby-muted lg:flex" aria-label="Navegación principal">
                    @foreach ($navLinks as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            @class([
                                'font-semibold text-aby-primary' => $link['active'],
                                'transition hover:text-aby-primary' => ! $link['active'],
                            ])
                            @if ($link['active']) aria-current="page" @endif
                        >{{ $link['label'] }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('reservar.create') }}" class="hidden rounded-full bg-aby-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-aby-primary-dark sm:inline-flex">
                        Agendar cita
                    </a>
                    <button
                        type="button"
                        data-mobile-menu-button
                        aria-expanded="false"
                        aria-controls="mobile-menu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-aby-line bg-white text-aby-ink lg:hidden"
                    >
                        <span class="sr-only">Abrir menú</span>
                        <x-site.icon name="menu" class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="hidden border-t border-aby-line bg-aby-bg px-4 pb-5 pt-3 lg:hidden">
                <nav class="mx-auto flex max-w-6xl flex-col gap-1" aria-label="Navegación móvil">
                    @foreach ($navLinks as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            @class([
                                'rounded-xl px-3 py-2.5 text-sm font-medium',
                                'bg-white text-aby-primary' => $link['active'],
                                'text-aby-ink hover:bg-white' => ! $link['active'],
                            ])
                        >{{ $link['label'] }}</a>
                    @endforeach
                    <a href="{{ route('reservar.create') }}" class="mt-2 inline-flex items-center justify-center rounded-full bg-aby-primary px-4 py-2.5 text-sm font-semibold text-white">
                        Agendar cita
                    </a>
                </nav>
            </div>
        </header>

        <main class="pt-16">
            @yield('content')
        </main>

        <footer class="border-t border-aby-line bg-white">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $site['site_name'] }}" class="h-9 w-9 rounded-full object-cover">
                        @else
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-aby-primary text-white">
                                <x-site.icon name="paw" class="h-5 w-5" />
                            </span>
                        @endif
                        <span class="font-display text-lg font-semibold tracking-tight text-aby-ink">{{ $site['site_name'] }}</span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-aby-muted">{{ $site['tagline'] }}</p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @foreach ($socialLinks as $social)
                            @if (! empty($site[$social['key']]))
                                <a
                                    href="{{ $site[$social['key']] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-aby-line text-aby-muted transition hover:border-aby-primary hover:text-aby-primary"
                                    aria-label="{{ $social['label'] }}"
                                >
                                    <x-site.icon :name="$social['icon']" class="h-4 w-4" />
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-aby-ink">Explorar</h2>
                    <nav class="mt-4 flex flex-col gap-2.5 text-sm text-aby-muted" aria-label="Enlaces del pie">
                        @foreach ($navLinks as $link)
                            <a href="{{ route($link['route']) }}" class="transition hover:text-aby-primary">{{ $link['label'] }}</a>
                        @endforeach
                        <a href="{{ route('reservar.create') }}" class="font-medium text-aby-primary transition hover:text-aby-primary-dark">Agendar cita</a>
                    </nav>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-aby-ink">Contacto</h2>
                    <ul class="mt-4 space-y-3 text-sm text-aby-muted">
                        <li class="flex gap-2.5">
                            <x-site.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <span>{{ $site['address'] }}</span>
                        </li>
                        <li class="flex gap-2.5">
                            <x-site.icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="hover:text-aby-primary">{{ $site['phone'] }}</a>
                        </li>
                        <li class="flex gap-2.5">
                            <x-site.icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-aby-primary" />
                            <a href="mailto:{{ $site['email'] }}" class="break-all hover:text-aby-primary">{{ $site['email'] }}</a>
                        </li>
                        @if (! empty($site['emergency_phone']))
                            <li class="flex gap-2.5">
                                <x-site.icon name="ambulance" class="mt-0.5 h-4 w-4 shrink-0 text-aby-accent" />
                                <span>Urgencias 24 h: <a href="tel:{{ preg_replace('/\s+/', '', $site['emergency_phone']) }}" class="font-medium text-aby-ink hover:text-aby-primary">{{ $site['emergency_phone'] }}</a></span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-aby-line">
                <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-5 text-xs text-aby-muted sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p>© {{ date('Y') }} {{ $site['site_name'] }}. Todos los derechos reservados.</p>
                    <a href="{{ route('login') }}" class="font-medium text-aby-muted transition hover:text-aby-primary">Acceso del equipo</a>
                </div>
            </div>
        </footer>

        <a
            href="{{ $floatingWhatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 rounded-full bg-aby-primary px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/15 transition hover:bg-aby-primary-dark"
            aria-label="Escríbenos por WhatsApp"
        >
            <x-site.icon name="whatsapp" class="h-5 w-5" />
            <span class="hidden sm:inline">WhatsApp</span>
        </a>

        <script>
            (function () {
                const button = document.querySelector('[data-mobile-menu-button]');
                const menu = document.getElementById('mobile-menu');

                if (!button || !menu) {
                    return;
                }

                button.addEventListener('click', () => {
                    const isOpen = !menu.classList.toggle('hidden');
                    button.setAttribute('aria-expanded', String(isOpen));
                });
            })();
        </script>
    </body>
</html>
