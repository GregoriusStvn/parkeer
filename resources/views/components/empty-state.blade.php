@props([
    'icon' => 'search',
    'title' => 'Belum ada data',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center px-6 py-12']) }}>
    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mb-4 dark:bg-slate-800/80 dark:border-slate-700 dark:text-slate-400">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
        {{ $title }}
    </h3>
    @if ($description)
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400 max-w-sm">
            {{ $description }}
        </p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
