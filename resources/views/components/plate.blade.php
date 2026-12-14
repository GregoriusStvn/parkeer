@props([
    'number' => null,
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'px-2 py-0.5 text-xs rounded',
        'md' => 'px-2.5 py-1 text-xs sm:text-sm rounded-md',
        'lg' => 'px-3.5 py-1.5 text-base sm:text-lg rounded-lg',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $plateText = filled($number) ? $number : trim((string) $slot);
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center justify-center font-mono font-bold tracking-wider uppercase tabular-nums whitespace-nowrap border bg-white text-slate-900 border-slate-300 shadow-[inset_0_-1px_0_rgba(15,23,42,0.08)] dark:bg-slate-950 dark:text-slate-50 dark:border-slate-700 {$sizeClass}",
]) }}>
    {{ $plateText }}
</span>
