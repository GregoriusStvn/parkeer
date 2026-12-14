@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page_title', 'Monitoring Log Aktivitas')
@section('page_subtitle', 'Jejak audit akses pengguna, transaksi gerbang, dan perubahan pengaturan')

@section('header_actions')
    @if ($logs->total() > 0)
        <button
            type="button"
            x-data
            @click="$dispatch('open-clear-logs-modal')"
            class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-800/80 dark:bg-rose-950/50 dark:text-rose-300 dark:hover:bg-rose-950"
        >
            <x-icon name="trash" class="w-4 h-4" />
            <span>Bersihkan Semua Log</span>
        </button>
    @endif
@endsection

@section('content')
    @php
        $kategoriOptions = [
            'auth' => ['label' => 'Akses / Auth', 'variant' => 'primary'],
            'parkir_masuk' => ['label' => 'Parkir Masuk', 'variant' => 'success'],
            'parkir_keluar' => ['label' => 'Parkir Keluar', 'variant' => 'warning'],
            'pengaturan' => ['label' => 'Pengaturan', 'variant' => 'neutral'],
            'user' => ['label' => 'Pengguna', 'variant' => 'primary'],
        ];

        $activeKategori = request('kategori');
        $activeUserId = request('user_id');
        $activeSearch = trim((string) request('search', ''));
    @endphp

    <div
        x-data="{
            clearAllOpen: false,
            deleteSingleOpen: false,
            deleteSingleAction: '',
            deleteSingleText: '',
            openDeleteSingle(action, text) {
                this.deleteSingleAction = action;
                this.deleteSingleText = text;
                this.deleteSingleOpen = true;
            }
        }"
        @open-clear-logs-modal.window="clearAllOpen = true"
        @keydown.escape.window="clearAllOpen = false; deleteSingleOpen = false"
        class="space-y-5"
    >
        {{-- Filter Bar --}}
        <form
            action="{{ route('admin.monitoring') }}"
            method="GET"
            class="bg-white border border-slate-200 rounded-xl p-4 dark:bg-slate-900 dark:border-slate-800"
        >
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-5">
                    <label for="search" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Cari Aktivitas
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="w-4 h-4" />
                        </span>
                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ $activeSearch }}"
                            placeholder="Cari plat nomor, tiket, atau deskripsi..."
                            class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500"
                        >
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="kategori" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Kategori
                    </label>
                    <select
                        id="kategori"
                        name="kategori"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriOptions as $key => $cfg)
                            <option value="{{ $key }}" @selected($activeKategori === $key)>{{ $cfg['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="user_id" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Pengguna
                    </label>
                    <select
                        id="user_id"
                        name="user_id"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                        <option value="">Semua Akun</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected((string) $activeUserId === (string) $u->id)>
                                {{ $u->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button
                        type="submit"
                        class="flex-1 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                    >
                        Terapkan
                    </button>
                    @if ($activeKategori || $activeUserId || $activeSearch !== '')
                        <a
                            href="{{ route('admin.monitoring') }}"
                            class="px-3 py-2 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Logs Table --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800">
            @if ($logs->isEmpty())
                <x-empty-state
                    icon="activity"
                    title="Belum ada log aktivitas"
                    description="Tidak ada catatan aktivitas yang sesuai dengan filter saat ini."
                >
                    @if ($activeKategori || $activeUserId || $activeSearch !== '')
                        <a
                            href="{{ route('admin.monitoring') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            Reset Filter
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                                <th class="px-5 py-3.5">Waktu</th>
                                <th class="px-4 py-3.5">Kategori</th>
                                <th class="px-4 py-3.5">Pengguna</th>
                                <th class="px-4 py-3.5">Aktivitas</th>
                                <th class="px-4 py-3.5">IP Address</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                            @foreach ($logs as $log)
                                @php
                                    $kat = $kategoriOptions[$log->kategori] ?? ['label' => ucfirst((string) $log->kategori), 'variant' => 'neutral'];
                                @endphp
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs tabular-nums text-slate-600 dark:text-slate-300">
                                        {{ $log->waktu_aktivitas?->format('d/m/Y H:i:s') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <x-badge :variant="$kat['variant']" size="sm">{{ $kat['label'] }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <p class="font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $log->user?->nama_lengkap ?? 'Sistem' }}
                                        </p>
                                        @if ($log->user?->username)
                                            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">
                                                {{ '@' . $log->user->username }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-800 dark:text-slate-200 max-w-md">
                                        {{ $log->aktivitas }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        <button
                                            type="button"
                                            @click="openDeleteSingle(@js(route('log.delete', $log)), @js($log->aktivitas))"
                                            aria-label="Hapus log"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/60"
                                        >
                                            <x-icon name="trash" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-800">
                        {{ $logs->withQueryString()->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Single Log Delete Modal --}}
        <div
            x-show="deleteSingleOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-log-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div @click="deleteSingleOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-[1px]" aria-hidden="true"></div>
            <div class="relative w-full max-w-md rounded-xl bg-white border border-slate-200 p-6 shadow-xl dark:bg-slate-900 dark:border-slate-800">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 dark:bg-rose-950 dark:text-rose-400">
                        <x-icon name="trash" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <h3 id="delete-log-title" class="text-base font-bold text-slate-900 dark:text-slate-50">
                            Hapus Catatan Log?
                        </h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400 line-clamp-3" x-text="deleteSingleText"></p>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="deleteSingleOpen = false"
                        class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Batal
                    </button>
                    <form :action="deleteSingleAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-rose-600 text-white hover:bg-rose-700"
                        >
                            Hapus Log
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Clear All Logs Confirmation Modal --}}
        <div
            x-show="clearAllOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="clear-logs-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div @click="clearAllOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-[1px]" aria-hidden="true"></div>
            <div class="relative w-full max-w-md rounded-xl bg-white border border-slate-200 p-6 shadow-xl dark:bg-slate-900 dark:border-slate-800">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 dark:bg-rose-950 dark:text-rose-400">
                        <x-icon name="alert" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 id="clear-logs-title" class="text-base font-bold text-slate-900 dark:text-slate-50">
                            Bersihkan Semua Log Aktivitas?
                        </h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                            Seluruh catatan audit aktivitas sistem (<span class="font-mono font-semibold">{{ number_format($logs->total(), 0, ',', '.') }}</span> entri) akan dihapus permanen dan tidak dapat dipulihkan.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="clearAllOpen = false"
                        class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Batal
                    </button>
                    <form action="{{ route('log.deleteAll') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-rose-600 text-white hover:bg-rose-700"
                        >
                            Ya, Bersihkan Semua
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
