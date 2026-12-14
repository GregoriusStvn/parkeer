@props([
    'variant' => 'neutral',
    'size' => 'md',
    'dot' => false,
])

@php
    $variants = [
        'neutral' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800/80 dark:text-slate-300 dark:border-slate-700',
        'primary' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/70 dark:text-blue-300 dark:border-blue-800/80',
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800/80',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800/80',
        'danger'  => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/70 dark:text-rose-300 dark:border-rose-800/80',
    ];

    $dotColors = [
        'neutral' => 'bg-slate-500 dark:bg-slate-400',
        'primary' => 'bg-blue-600 dark:bg-blue-400',
        'success' => 'bg-emerald-600 dark:bg-emerald-400',
        'warning' => 'bg-amber-600 dark:bg-amber-400',
        'danger'  => 'bg-rose-600 dark:bg-rose-400',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-[11px]',
        'md' => 'px-2.5 py-0.5 text-xs',
    ];

    $variantClass = $variants[$variant] ?? $variants['neutral'];
    $dotClass = $dotColors[$variant] ?? $dotColors['neutral'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center gap-1.5 rounded-full border font-semibold leading-5 whitespace-nowrap {$variantClass} {$sizeClass}",
]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
