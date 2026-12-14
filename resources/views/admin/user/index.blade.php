@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')
@section('page_subtitle', 'Atur akun administrator, petugas pos, dan pemilik area')

@section('header_actions')
    <a
        href="{{ route('user.create') }}"
        class="tactile-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
    >
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('content')
    @php
        $activeRole = request('role');
        $activeSearch = trim((string) request('search', ''));
        $roleTabs = [
            ['key' => null, 'label' => 'Semua', 'count' => (int) ($roleCounts['all'] ?? 0)],
            ['key' => 'admin', 'label' => 'Admin', 'count' => (int) ($roleCounts['admin'] ?? 0)],
            ['key' => 'petugas', 'label' => 'Petugas', 'count' => (int) ($roleCounts['petugas'] ?? 0)],
            ['key' => 'owner', 'label' => 'Owner', 'count' => (int) ($roleCounts['owner'] ?? 0)],
        ];
    @endphp

    <div
        x-data="{
            deleteModalOpen: false,
            deleteAction: '',
            deleteName: '',
            openDelete(action, name) {
                this.deleteAction = action;
                this.deleteName = name;
                this.deleteModalOpen = true;
            }
        }"
        @keydown.escape.window="deleteModalOpen = false"
        class="space-y-5"
    >
        {{-- Filter Pills & Search Bar --}}
        <div class="bg-white border border-slate-200 rounded-xl p-4 dark:bg-slate-900 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <nav aria-label="Filter peran pengguna" class="flex flex-wrap items-center gap-2">
                @foreach ($roleTabs as $tab)
                    @php
                        $isActive = $tab['key'] === null
                            ? !in_array($activeRole, ['admin', 'petugas', 'owner'], true)
                            : $activeRole === $tab['key'];
                        $queryParams = array_filter([
                            'role' => $tab['key'],
                            'search' => $activeSearch !== '' ? $activeSearch : null,
                        ], fn ($v) => $v !== null && $v !== '');
                    @endphp
                    <a
                        href="{{ route('user.index', $queryParams) }}"
                        @class([
                            'inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors',
                            'bg-blue-700 text-white border-blue-700 dark:bg-blue-600 dark:border-blue-600' => $isActive,
                            'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900 dark:bg-slate-800/70 dark:text-slate-300 dark:border-slate-700 dark:hover:bg-slate-800' => !$isActive,
                        ])
                    >
                        <span>{{ $tab['label'] }}</span>
                        <span @class([
                            'px-1.5 py-0.5 rounded font-mono text-[11px] tabular-nums',
                            'bg-blue-800/60 text-blue-50 dark:bg-blue-700/80' => $isActive,
                            'bg-slate-200/80 text-slate-700 dark:bg-slate-700 dark:text-slate-200' => !$isActive,
                        ])>
                            {{ number_format($tab['count'], 0, ',', '.') }}
                        </span>
                    </a>
                @endforeach
            </nav>

            <form action="{{ route('user.index') }}" method="GET" class="flex items-center gap-2 w-full lg:w-auto">
                @if (in_array($activeRole, ['admin', 'petugas', 'owner'], true))
                    <input type="hidden" name="role" value="{{ $activeRole }}">
                @endif
                <div class="relative flex-1 lg:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <x-icon name="search" class="w-4 h-4" />
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $activeSearch }}"
                        placeholder="Cari nama atau username..."
                        aria-label="Cari pengguna"
                        class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500"
                    >
                </div>
                <button
                    type="submit"
                    class="px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Cari
                </button>
                @if ($activeSearch !== '' || $activeRole)
                    <a
                        href="{{ route('user.index') }}"
                        class="px-3 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- User Table --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800">
            @if ($users->isEmpty())
                <x-empty-state
                    icon="users"
                    title="Pengguna tidak ditemukan"
                    description="Tidak ada akun yang cocok dengan pencarian atau filter peran saat ini."
                >
                    @if ($activeSearch !== '' || $activeRole)
                        <a
                            href="{{ route('user.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            Tampilkan Semua Pengguna
                        </a>
                    @else
                        <a
                            href="{{ route('user.create') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                        >
                            <x-icon name="plus" class="w-4 h-4" />
                            <span>Tambah Pengguna</span>
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                                <th class="px-5 py-3.5">Nama Lengkap</th>
                                <th class="px-4 py-3.5">Username</th>
                                <th class="px-4 py-3.5">Peran</th>
                                <th class="px-4 py-3.5">Status Akun</th>
                                <th class="px-4 py-3.5">Login Terakhir</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                            @foreach ($users as $user)
                                @php
                                    $isSelf = auth()->id() === $user->id;
                                    $words = preg_split('/\s+/', trim($user->nama_lengkap), -1, PREG_SPLIT_NO_EMPTY) ?: ['U'];
                                    $initials = count($words) >= 2
                                        ? mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
                                        : mb_strtoupper(mb_substr($words[0], 0, 2));

                                    $roleBadge = match ($user->role) {
                                        'admin' => ['label' => 'Admin', 'variant' => 'primary'],
                                        'owner' => ['label' => 'Owner', 'variant' => 'success'],
                                        default => ['label' => 'Petugas', 'variant' => 'neutral'],
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200">
                                                {{ $initials }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-semibold text-slate-900 dark:text-slate-100">
                                                        {{ $user->nama_lengkap }}
                                                    </span>
                                                    @if ($isSelf)
                                                        <x-badge variant="primary" size="sm">Anda</x-badge>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs text-slate-700 dark:text-slate-300">
                                        {{ $user->username }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <x-badge :variant="$roleBadge['variant']" size="sm">
                                            {{ $roleBadge['label'] }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-2.5">
                                            <x-badge :variant="$user->status_aktif ? 'success' : 'danger'" size="sm" :dot="true">
                                                {{ $user->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                            </x-badge>
                                            @if (!$isSelf)
                                                <form action="{{ route('user.toggle', $user) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="text-xs font-semibold text-slate-500 hover:text-blue-700 underline underline-offset-2 dark:text-slate-400 dark:hover:text-blue-400"
                                                    >
                                                        {{ $user->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Belum pernah' }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('user.edit', $user) }}"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                            >
                                                <x-icon name="edit" class="w-3.5 h-3.5" />
                                                <span>Ubah</span>
                                            </a>
                                            @if (!$isSelf)
                                                <button
                                                    type="button"
                                                    @click="openDelete(@js(route('user.destroy', $user)), @js($user->nama_lengkap))"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-800/80 dark:bg-rose-950/50 dark:text-rose-300 dark:hover:bg-rose-950"
                                                >
                                                    <x-icon name="trash" class="w-3.5 h-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-400 dark:text-slate-500 cursor-not-allowed"
                                                    title="Akun yang sedang login tidak dapat dihapus"
                                                >
                                                    Terkunci
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-800">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Delete Confirmation Modal --}}
        <div
            x-show="deleteModalOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-user-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div
                @click="deleteModalOpen = false"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-[1px]"
                aria-hidden="true"
            ></div>
            <div class="relative w-full max-w-md rounded-xl bg-white border border-slate-200 p-6 shadow-xl dark:bg-slate-900 dark:border-slate-800">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 dark:bg-rose-950 dark:text-rose-400">
                        <x-icon name="alert" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 id="delete-user-title" class="text-base font-bold text-slate-900 dark:text-slate-50">
                            Hapus Akun Pengguna?
                        </h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                            Akun <span class="font-semibold text-slate-900 dark:text-slate-100" x-text="deleteName"></span> akan dihapus permanen. Pengguna yang memiliki riwayat transaksi parkir tidak dapat dihapus.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Batal
                    </button>
                    <form :action="deleteAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-rose-600 text-white hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-500"
                        >
                            Ya, Hapus Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
