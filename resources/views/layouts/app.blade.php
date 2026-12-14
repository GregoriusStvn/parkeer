@props([
    'title' => null,
    'pageTitle' => null,
    'pageSubtitle' => null,
    'headerActions' => null,
])

@php
    $resolvedTitle = $title ?? ($__env->hasSection('title') ? trim($__env->yieldContent('title')) : 'Dashboard');
    $resolvedPageTitle = $pageTitle ?? ($__env->hasSection('page_title') ? trim($__env->yieldContent('page_title')) : $resolvedTitle);
    $resolvedPageSubtitle = $pageSubtitle ?? ($__env->hasSection('page_subtitle') ? trim($__env->yieldContent('page_subtitle')) : null);

    $authUser = auth()->user();
    $role = $authUser?->role ?? 'petugas';
    $displayName = $authUser?->nama_lengkap ?? $authUser?->username ?? 'Pengguna';
    $username = $authUser?->username ?? '-';

    $words = preg_split('/\s+/', trim($displayName), -1, PREG_SPLIT_NO_EMPTY) ?: ['P'];
    $initials = count($words) >= 2
        ? mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
        : mb_strtoupper(mb_substr($words[0], 0, 2));

    $roleConfig = match ($role) {
        'admin' => ['label' => 'Administrator', 'variant' => 'primary'],
        'owner' => ['label' => 'Pemilik', 'variant' => 'success'],
        default => ['label' => 'Petugas Pos', 'variant' => 'neutral'],
    };

    $navItems = match ($role) {
        'admin' => [
            [
                'label' => 'Ringkasan',
                'route' => 'admin.dashboard',
                'active' => request()->routeIs('admin.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Kelola Pengguna',
                'route' => 'user.index',
                'active' => request()->routeIs('user.*'),
                'icon' => 'users',
            ],
            [
                'label' => 'Tarif & Zona',
                'route' => 'pengaturan.index',
                'active' => request()->routeIs('pengaturan.*'),
                'icon' => 'settings',
            ],
            [
                'label' => 'Log Aktivitas',
                'route' => 'admin.monitoring',
                'active' => request()->routeIs('admin.monitoring'),
                'icon' => 'activity',
            ],
            [
                'label' => 'Laporan Keuangan',
                'route' => 'laporan.index',
                'active' => request()->routeIs('laporan.*'),
                'icon' => 'chart',
            ],
        ],
        'owner' => [
            [
                'label' => 'Laporan Keuangan',
                'route' => 'laporan.index',
                'active' => request()->routeIs('laporan.*'),
                'icon' => 'chart',
            ],
        ],
        default => [
            [
                'label' => 'Pos Operasional',
                'route' => 'petugas.dashboard',
                'active' => request()->routeIs('petugas.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Kendaraan Masuk',
                'route' => 'petugas.masuk',
                'active' => request()->routeIs('petugas.masuk', 'petugas.cetakKarcis'),
                'icon' => 'arrow-in',
            ],
            [
                'label' => 'Kendaraan Keluar',
                'route' => 'petugas.keluar',
                'active' => request()->routeIs('petugas.keluar', 'petugas.cetakStruk'),
                'icon' => 'arrow-out',
            ],
        ],
    };

    $homeRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'owner' => 'laporan.index',
        default => 'petugas.dashboard',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $resolvedTitle }} — PARKEER</title>

    {{-- Early theme initialization to prevent FOUC --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('parkeer-theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.style.colorScheme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.style.colorScheme = 'light';
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 dark:bg-[#0B1120] dark:text-slate-50 antialiased">
    <div
        x-data="{ mobileOpen: false }"
        @keydown.escape.window="mobileOpen = false"
        data-app-shell
        class="min-h-screen flex flex-col lg:flex-row"
    >
        {{-- Mobile Sidebar Drawer Backdrop --}}
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-[1px] lg:hidden no-print"
            aria-hidden="true"
        ></div>

        {{-- Mobile Sidebar Drawer --}}
        <aside
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            data-app-sidebar
            aria-label="Navigasi Utama"
            class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col bg-white border-r border-slate-200 dark:bg-slate-900 dark:border-slate-800 lg:hidden no-print"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200 dark:border-slate-800">
                <a href="{{ route($homeRoute) }}" class="focus:outline-none">
                    <x-brand-logo size="sm" :showTagline="true" />
                </a>
                <button
                    type="button"
                    @click="mobileOpen = false"
                    aria-label="Tutup menu navigasi"
                    class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-100 dark:hover:bg-slate-800"
                >
                    <x-icon name="close" class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                    Menu {{ $roleConfig['label'] }}
                </p>
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @click="mobileOpen = false"
                        @class([
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors',
                            'bg-blue-50 text-blue-700 border border-blue-200/80 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800/70' => $item['active'],
                            'text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent dark:text-slate-400 dark:hover:text-slate-100 dark:hover:bg-slate-800/80' => !$item['active'],
                        ])
                    >
                        <x-icon :name="$item['icon']" class="w-5 h-5" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-700 text-white font-bold text-sm flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">
                            {{ $displayName }}
                        </p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <x-badge :variant="$roleConfig['variant']" size="sm">{{ $roleConfig['label'] }}</x-badge>
                        </div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 dark:text-rose-300 dark:bg-rose-950/50 dark:hover:bg-rose-950 dark:border-rose-800/80"
                    >
                        <x-icon name="logout" class="w-4 h-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Desktop Fixed Sidebar --}}
        <aside
            data-app-sidebar
            aria-label="Navigasi Utama"
            class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-slate-200 dark:bg-slate-900 dark:border-slate-800 no-print"
        >
            <div class="h-16 px-5 flex items-center border-b border-slate-200 dark:border-slate-800">
                <a href="{{ route($homeRoute) }}" class="focus:outline-none">
                    <x-brand-logo size="sm" :showTagline="true" />
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
                <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                    Menu {{ $roleConfig['label'] }}
                </p>
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors',
                            'bg-blue-50 text-blue-700 border border-blue-200/80 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800/70' => $item['active'],
                            'text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent dark:text-slate-400 dark:hover:text-slate-100 dark:hover:bg-slate-800/80' => !$item['active'],
                        ])
                    >
                        <x-icon :name="$item['icon']" class="w-5 h-5" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-700 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">
                            {{ $displayName }}
                        </p>
                        <p class="text-xs font-mono text-slate-500 dark:text-slate-400 truncate">
                            {{ '@' . $username }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <x-badge :variant="$roleConfig['variant']" size="sm">{{ $roleConfig['label'] }}</x-badge>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-rose-700 hover:bg-rose-50 dark:text-slate-400 dark:hover:text-rose-300 dark:hover:bg-rose-950/60"
                        >
                            <x-icon name="logout" class="w-4 h-4" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div data-app-main class="flex-1 lg:pl-64 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <header
                data-app-topbar
                class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 dark:bg-slate-900/95 dark:border-slate-800 no-print"
            >
                <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            @click="mobileOpen = true"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-100 dark:hover:bg-slate-800"
                        >
                            <x-icon name="menu" class="w-5 h-5" />
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-lg font-bold tracking-tight text-slate-900 dark:text-slate-50 truncate">
                                {{ $resolvedPageTitle }}
                            </h1>
                            @if ($resolvedPageSubtitle)
                                <p class="hidden sm:block text-xs text-slate-500 dark:text-slate-400 truncate">
                                    {{ $resolvedPageSubtitle }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        {{-- Live WIB Clock --}}
                        <div
                            x-data="{
                                timeText: '--:--:-- WIB',
                                dateText: '',
                                updateClock() {
                                    const now = new Date();
                                    const timeParts = new Intl.DateTimeFormat('id-ID', {
                                        timeZone: 'Asia/Jakarta',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        second: '2-digit',
                                        hour12: false
                                    }).format(now).replace(/\./g, ':');
                                    const dateParts = new Intl.DateTimeFormat('id-ID', {
                                        timeZone: 'Asia/Jakarta',
                                        weekday: 'short',
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric'
                                    }).format(now);
                                    this.timeText = timeParts + ' WIB';
                                    this.dateText = dateParts;
                                }
                            }"
                            x-init="updateClock(); setInterval(() => updateClock(), 1000)"
                            class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300"
                        >
                            <x-icon name="clock" class="w-4 h-4 text-blue-700 dark:text-blue-400" />
                            <span x-text="dateText" class="hidden md:inline text-xs font-medium text-slate-500 dark:text-slate-400"></span>
                            <span x-text="timeText" class="font-mono text-xs font-semibold tabular-nums text-slate-900 dark:text-slate-100"></span>
                        </div>

                        {{-- Light / Dark Mode Toggle --}}
                        <button
                            type="button"
                            x-data
                            @click="$store.theme.toggle()"
                            :aria-label="$store.theme.isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                            :title="$store.theme.isDark ? 'Mode Terang' : 'Mode Gelap'"
                            class="p-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-slate-50"
                        >
                            <span x-show="!$store.theme.isDark">
                                <x-icon name="moon" class="w-4 h-4" />
                            </span>
                            <span x-show="$store.theme.isDark" x-cloak>
                                <x-icon name="sun" class="w-4 h-4 text-amber-400" />
                            </span>
                        </button>

                        {{-- Compact User Pill on Header --}}
                        <div class="hidden md:flex items-center gap-2 pl-2 border-l border-slate-200 dark:border-slate-800">
                            <div class="w-8 h-8 rounded-lg bg-blue-700 text-white font-bold text-xs flex items-center justify-center">
                                {{ $initials }}
                            </div>
                            <x-badge :variant="$roleConfig['variant']" size="sm">{{ $roleConfig['label'] }}</x-badge>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Header Actions Bar (when provided by views) --}}
            @if ((isset($headerActions) && $headerActions->isNotEmpty()) || $__env->hasSection('header_actions'))
                <div class="border-b border-slate-200 bg-white dark:bg-slate-900/60 dark:border-slate-800 no-print">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3">
                        @if ($resolvedPageSubtitle)
                            <p class="sm:hidden text-xs text-slate-500 dark:text-slate-400">
                                {{ $resolvedPageSubtitle }}
                            </p>
                        @endif
                        <div class="flex flex-wrap items-center gap-2 ml-auto">
                            @if (isset($headerActions) && $headerActions->isNotEmpty())
                                {{ $headerActions }}
                            @else
                                @yield('header_actions')
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Flash Toasts --}}
            @if (session('success') || session('error'))
                <div
                    data-flash-toast
                    class="fixed bottom-4 right-4 z-50 w-[calc(100%-2rem)] max-w-sm space-y-2 no-print"
                >
                    @if (session('success'))
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-init="setTimeout(() => show = false, 5500)"
                            x-transition:enter="transition ease-out duration-200 transform"
                            x-transition:enter-start="translate-y-2 opacity-0"
                            x-transition:enter-end="translate-y-0 opacity-100"
                            x-transition:leave="transition ease-in duration-150 transform"
                            x-transition:leave-start="translate-y-0 opacity-100"
                            x-transition:leave-end="translate-y-2 opacity-0"
                            role="status"
                            class="flex items-start gap-3 p-4 rounded-xl bg-white border border-emerald-200 shadow-lg dark:bg-slate-900 dark:border-emerald-800"
                        >
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 dark:bg-emerald-950 dark:text-emerald-400">
                                <x-icon name="check" class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0 text-sm text-slate-800 dark:text-slate-100 font-medium">
                                {{ session('success') }}
                            </div>
                            <button
                                type="button"
                                @click="show = false"
                                aria-label="Tutup notifikasi"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <x-icon name="close" class="w-4 h-4" />
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-init="setTimeout(() => show = false, 6500)"
                            x-transition:enter="transition ease-out duration-200 transform"
                            x-transition:enter-start="translate-y-2 opacity-0"
                            x-transition:enter-end="translate-y-0 opacity-100"
                            x-transition:leave="transition ease-in duration-150 transform"
                            x-transition:leave-start="translate-y-0 opacity-100"
                            x-transition:leave-end="translate-y-2 opacity-0"
                            role="alert"
                            class="flex items-start gap-3 p-4 rounded-xl bg-white border border-rose-200 shadow-lg dark:bg-slate-900 dark:border-rose-800"
                        >
                            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 dark:bg-rose-950 dark:text-rose-400">
                                <x-icon name="alert" class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0 text-sm text-slate-800 dark:text-slate-100 font-medium">
                                {{ session('error') }}
                            </div>
                            <button
                                type="button"
                                @click="show = false"
                                aria-label="Tutup notifikasi"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <x-icon name="close" class="w-4 h-4" />
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Main Page Body --}}
            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @if (isset($slot) && $slot->isNotEmpty())
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endif
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
