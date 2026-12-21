@props([
    'path' => null,
    'alt' => '',
    'label' => '',
    'initials' => false,
    'icon' => 'paw',
    'iconClass' => 'h-10 w-10',
])

@php
    $url = \App\Support\SiteContent::imageUrl($path);
    $initialsText = '';

    if ($initials && trim($label) !== '') {
        $words = preg_split('/\s+/', trim($label)) ?: [];

        foreach (array_slice($words, 0, 2) as $word) {
            if ($word !== '' && ! str_starts_with(mb_strtolower($word), 'dr')) {
                $initialsText .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        if ($initialsText === '') {
            foreach (array_slice($words, 0, 2) as $word) {
                $initialsText .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }
    }
@endphp

@if ($url)
    <img src="{{ $url }}" alt="{{ $alt ?: $label }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-aby-soft text-aby-primary']) }} role="img" aria-label="{{ $alt ?: $label }}">
        @if ($initialsText !== '')
            <span class="font-display text-2xl font-semibold tracking-tight">{{ $initialsText }}</span>
        @else
            <x-site.icon :name="$icon" :class="$iconClass" />
        @endif
    </div>
@endif
