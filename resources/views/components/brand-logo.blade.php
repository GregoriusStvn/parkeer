@props([
    'size' => 'md',
    'showTagline' => false,
    'showWordmark' => true,
    'inverted' => false,
])

@php
    $sizes = [
        'sm' => [
            'icon' => 'w-8 h-8',
            'wordmark' => 'text-base',
            'tagline' => 'text-[10px]',
        ],
        'md' => [
            'icon' => 'w-9 h-9',
            'wordmark' => 'text-lg',
            'tagline' => 'text-[11px]',
        ],
        'lg' => [
            'icon' => 'w-11 h-11',
            'wordmark' => 'text-2xl',
            'tagline' => 'text-xs',
        ],
    ];
    $cfg = $sizes[$size] ?? $sizes['md'];
    $wordmarkColor = $inverted ? 'text-slate-50' : 'text-slate-900 dark:text-slate-50';
    $taglineColor = $inverted ? 'text-slate-400' : 'text-slate-500 dark:text-slate-400';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="{{ $cfg['icon'] }} shrink-0">
        {{-- Map-pin architectural silhouette in Cobalt Blue --}}
        <path d="M20 3C11.716 3 5 9.61 5 17.763C5 26.86 15.86 34.72 19.01 36.835C19.61 37.238 20.39 37.238 20.99 36.835C24.14 34.72 35 26.86 35 17.763C35 9.61 28.284 3 20 3Z" fill="#1D4ED8"/>
        <path d="M20 3C28.284 3 35 9.61 35 17.763C35 26.86 24.14 34.72 20.99 36.835C20.69 37.037 20.345 37.138 20 37.138V3Z" fill="#2563EB"/>
        {{-- Emerald Leaf indicator dot / corner accent --}}
        <path d="M28.5 6.5C31.5 6.5 33.5 8.5 33.5 11.5C30.5 11.5 28.5 9.5 28.5 6.5Z" fill="#10B981"/>
        {{-- Inner clean circular bay --}}
        <circle cx="20" cy="17.5" r="10.25" fill="#F8FAFC"/>
        {{-- Crisp front-view car silhouette inside pin --}}
        <path d="M14.2 17.4L15.35 14.35C15.65 13.55 16.41 13 17.27 13H22.73C23.59 13 24.35 13.55 24.65 14.35L25.8 17.4C26.5 17.72 27 18.42 27 19.25V21.5C27 22.05 26.55 22.5 26 22.5H25C24.45 22.5 24 22.05 24 21.5V21H16V21.5C16 22.05 15.55 22.5 15 22.5H14C13.45 22.5 13 22.05 13 21.5V19.25C13 18.42 13.5 17.72 14.2 17.4Z" fill="#1D4ED8"/>
        {{-- Car windshield --}}
        <path d="M16.35 14.6L15.65 16.6H24.35L23.65 14.6C23.51 14.23 23.15 14 22.75 14H17.25C16.85 14 16.49 14.23 16.35 14.6Z" fill="#EFF6FF"/>
        {{-- Headlights in Emerald Leaf --}}
        <circle cx="15.5" cy="18.9" r="0.95" fill="#10B981"/>
        <circle cx="24.5" cy="18.9" r="0.95" fill="#10B981"/>
    </svg>

    @if ($showWordmark)
        <div class="flex flex-col leading-none">
            <span class="{{ $cfg['wordmark'] }} font-extrabold tracking-tight {{ $wordmarkColor }}">
                PARKEER
            </span>
            @if ($showTagline)
                <span class="{{ $cfg['tagline'] }} font-medium tracking-wide uppercase {{ $taglineColor }} mt-0.5">
                    Sistem Manajemen Parkir
                </span>
            @endif
        </div>
    @endif
</div>
