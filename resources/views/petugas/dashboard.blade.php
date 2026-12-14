@extends('layouts.app')

@section('title', 'Pos Operasional')
@section('page_title', 'Pos Operasional Petugas')
@section('page_subtitle', 'Gerbang masuk, gerbang keluar tunai, dan pemantauan slot zona parkir')

@section('header_actions')
    <a
        href="{{ route('petugas.masuk') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 shadow-xs"
    >
        <x-icon name="arrow-in" class="w-4 h-4" />
        <span>Kendaraan Masuk</span>
    </a>
    <a
        href="{{ route('petugas.keluar') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs"
    >
        <x-icon name="cash" class="w-4 h-4" />
        <span>Proses Keluar Tunai</span>
    </a>
@endsection

@section('content')
    @php
        $totalTersedia = $areas->sum(fn ($area) => (int) $area->tersedia);
        $totalKapasitas = $areas->sum(fn ($area) => (int) $area->kapasitas);
    @endphp

    <div class="space-y-6">
        {{-- Asymmetric 2-Panel Gate In & Gate Out Primary Action Panels --}}
        <section aria-label="Aksi Utama Gerbang" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Gate In (7 cols) --}}
            <a
                href="{{ route('petugas.masuk') }}"
                class="tactile-btn group lg:col-span-7 relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-6 sm:p-7 hover:border-blue-600 dark:bg-slate-900 dark:border-slate-800 dark:hover:border-blue-500 transition-colors flex flex-col justify-between gap-6"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center shrink-0 dark:bg-blue-950/70 dark:border-blue-800/80 dark:text-blue-300">
                            <x-icon name="arrow-in" class="w-7 h-7" />
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">
                                    Gerbang Masuk
                                </span>
                                <x-badge variant="primary" size="sm" :dot="true">
                                    <span class="font-mono tabular-nums">{{ $totalTersedia }}</span>&nbsp;slot tersedia
                                </x-badge>
                            </div>
                            <h2 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-slate-50">
                                Catat Kendaraan Masuk
                            </h2>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                                Input plat nomor kendaraan, pilih jenis &amp; zona parkir, lalu cetak karcis barcode 80mm.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                        Kapasitas aktif: <strong class="font-mono tabular-nums text-slate-700 dark:text-slate-200">{{ $totalTersedia }}/{{ $totalKapasitas }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white group-hover:bg-blue-800">
                        <x-icon name="ticket" class="w-4 h-4" />
                        <span>Buka Form Masuk</span>
                    </span>
                </div>
            </a>

            {{-- Gate Out (5 cols) --}}
            <a
                href="{{ route('petugas.keluar') }}"
                class="tactile-btn group lg:col-span-5 relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-6 sm:p-7 hover:border-emerald-600 dark:bg-slate-900 dark:border-slate-800 dark:hover:border-emerald-500 transition-colors flex flex-col justify-between gap-6"
            >
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 dark:bg-emerald-950/70 dark:border-emerald-800/80 dark:text-emerald-300">
                        <x-icon name="arrow-out" class="w-7 h-7" />
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                                Gerbang Keluar
                            </span>
                            <x-badge variant="success" size="sm" :dot="true">
                                Tunai (Cash Only)
                            </x-badge>
                        </div>
                        <h2 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-slate-50">
                            Proses Keluar &amp; Bayar
                        </h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                            Cari tiket atau plat nomor, hitung kembalian tunai, dan cetak struk lunas.
                        </p>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                        Sedang parkir: <strong class="font-mono tabular-nums text-slate-700 dark:text-slate-200">{{ $shiftStats['sedang_parkir'] ?? 0 }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white group-hover:bg-emerald-700">
                        <x-icon name="cash" class="w-4 h-4" />
                        <span>Buka Kasir Keluar</span>
                    </span>
                </div>
            </a>
        </section>

        {{-- Shift Summary KPI Strip --}}
        <section aria-label="Ringkasan Shift Hari Ini" class="bg-white border border-slate-200 rounded-xl dark:bg-slate-900 dark:border-slate-800 overflow-hidden">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-800">
                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Masuk Hari Ini
                        </span>
                        <x-icon name="arrow-in" class="w-4 h-4 text-blue-700 dark:text-blue-400" />
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        {{ number_format($shiftStats['masuk_hari_ini'] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Kendaraan tercatat masuk</p>
                </div>

                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Keluar Hari Ini
                        </span>
                        <x-icon name="arrow-out" class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        {{ number_format($shiftStats['keluar_hari_ini'] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Transaksi selesai lunas</p>
                </div>

                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Tunai Hari Ini
                        </span>
                        <x-icon name="cash" class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold font-mono tabular-nums text-emerald-700 dark:text-emerald-400">
                        Rp {{ number_format($shiftStats['tunai_hari_ini'] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Total setoran tunai shift</p>
                </div>

                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Sedang Parkir
                        </span>
                        <x-icon name="car" class="w-4 h-4 text-slate-500 dark:text-slate-400" />
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        {{ number_format($shiftStats['sedang_parkir'] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Unit masih di dalam area</p>
                </div>
            </div>
        </section>

        {{-- Live Zone Availability Bars --}}
        <section aria-label="Ketersediaan Slot Zona" class="space-y-3">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Ketersediaan Slot Zona</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Pembaruan langsung kapasitas dan sisa slot setiap zona parkir</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($areas as $area)
                    @php
                        $kapasitas = (int) $area->kapasitas;
                        $terisi = (int) $area->terisi;
                        $tersedia = (int) $area->tersedia;
                        $okupansi = (int) $area->okupansi_persen;
                        $remainingPercent = $kapasitas > 0 ? ($tersedia / $kapasitas) * 100 : 0;

                        $isFull = $tersedia <= 0;
                        $isLow = !$isFull && $remainingPercent < 15;

                        $barClass = $isFull
                            ? 'bg-rose-600 dark:bg-rose-500'
                            : ($isLow ? 'bg-amber-500 dark:bg-amber-400' : 'bg-blue-700 dark:bg-blue-500');

                        $badgeVariant = $isFull ? 'danger' : ($isLow ? 'warning' : 'success');
                        $badgeLabel = $isFull ? 'Penuh' : ($isLow ? 'Hampir Penuh' : 'Tersedia');

                        $vehicleIcon = match (strtolower($area->tarif?->kode ?? '')) {
                            'motor' => 'motorcycle',
                            'mobil' => 'car',
                            default => 'truck',
                        };
                    @endphp
                    <div class="rounded-xl bg-white border border-slate-200 p-5 dark:bg-slate-900 dark:border-slate-800 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                                    <x-icon :name="$vehicleIcon" class="w-5 h-5" />
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-slate-500 dark:text-slate-400">{{ $area->kode_area }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100 truncate">{{ $area->nama_area }}</h3>
                                </div>
                            </div>
                            <x-badge :variant="$badgeVariant" size="sm" :dot="true">{{ $badgeLabel }}</x-badge>
                        </div>

                        <div class="flex items-baseline justify-between gap-2">
                            <div>
                                <span class="text-xs text-slate-500 dark:text-slate-400">Sisa Slot</span>
                                <p class="text-2xl font-extrabold font-mono tabular-nums {{ $isFull ? 'text-rose-700 dark:text-rose-400' : ($isLow ? 'text-amber-700 dark:text-amber-400' : 'text-slate-900 dark:text-slate-50') }}">
                                    {{ $tersedia }}
                                    <span class="text-sm font-semibold text-slate-400 dark:text-slate-500">/ {{ $kapasitas }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Tarif</span>
                                <p class="text-sm font-bold font-mono tabular-nums text-slate-800 dark:text-slate-200">
                                    Rp {{ number_format($area->tarif?->tarif_per_jam ?? 0, 0, ',', '.') }}/jam
                                </p>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 mb-1.5">
                                <span>Terisi <strong class="font-mono tabular-nums text-slate-700 dark:text-slate-300">{{ $terisi }}</strong> unit</span>
                                <span class="font-mono tabular-nums font-semibold">{{ $okupansi }}%</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div
                                    class="h-full rounded-full transition-all duration-300 {{ $barClass }}"
                                    style="width: {{ min(100, max(0, $okupansi)) }}%"
                                ></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Live Parked Vehicles Table --}}
        <section aria-label="Kendaraan Sedang Parkir" class="rounded-xl bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Kendaraan Sedang Parkir</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Daftar kendaraan aktif terbaru — pilih langsung untuk proses keluar atau cetak ulang karcis</p>
                </div>
                <a
                    href="{{ route('petugas.keluar') }}"
                    class="text-xs font-semibold text-blue-700 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 inline-flex items-center gap-1"
                >
                    <span>Lihat semua di Kasir Keluar</span>
                    <x-icon name="arrow-out" class="w-3.5 h-3.5" />
                </a>
            </div>

            @if ($activeVehicles->isEmpty())
                <x-empty-state
                    icon="car"
                    title="Belum ada kendaraan di dalam area"
                    description="Catat kendaraan masuk terlebih dahulu untuk menampilkan daftar parkir aktif."
                >
                    <a
                        href="{{ route('petugas.masuk') }}"
                        class="tactile-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800"
                    >
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Catat Kendaraan Masuk</span>
                    </a>
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 dark:border-slate-800 dark:bg-slate-800/40 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                <th class="px-5 py-3">Kode Tiket</th>
                                <th class="px-5 py-3">Plat Nomor</th>
                                <th class="px-5 py-3">Jenis &amp; Zona</th>
                                <th class="px-5 py-3">Waktu Masuk</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                            @foreach ($activeVehicles as $t)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="px-5 py-3.5 font-mono text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                        {{ $t->kode_tiket }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <x-plate :number="$t->kendaraan?->plat_nomor ?? '-'" size="sm" />
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $t->tarif?->nama_jenis ?? '-' }}
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $t->area?->nama_area ?? '-' }}
                                            @if ($t->area?->kode_area)
                                                <span class="font-mono">({{ $t->area->kode_area }})</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="font-mono text-xs font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                            {{ $t->waktu_masuk?->format('d/m/Y H:i') }} WIB
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $t->waktu_masuk?->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('petugas.cetakKarcis', $t) }}"
                                                class="tactile-btn inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                            >
                                                <x-icon name="printer" class="w-3.5 h-3.5" />
                                                <span>Karcis</span>
                                            </a>
                                            <a
                                                href="{{ route('petugas.keluar', ['transaksi_id' => $t->id]) }}"
                                                class="tactile-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700"
                                            >
                                                <x-icon name="cash" class="w-3.5 h-3.5" />
                                                <span>Proses Keluar</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
