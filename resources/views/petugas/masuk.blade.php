@extends('layouts.app')

@section('title', 'Kendaraan Masuk')
@section('page_title', 'Catat Kendaraan Masuk')
@section('page_subtitle', 'Registrasi plat nomor dan cetak karcis parkir thermal 80mm')

@section('header_actions')
    <a
        href="{{ route('petugas.dashboard') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="chevron-left" class="w-4 h-4" />
        <span>Kembali ke Pos</span>
    </a>
@endsection

@section('content')
    @php
        $areasByTariff = $areas->groupBy('tariff_id')->map(function ($group) {
            $firstAvailable = $group->first(fn ($area) => $area->aktif && $area->tersedia > 0);
            $fallback = $group->first();
            return [
                'default_area_id' => $firstAvailable?->id ?? $fallback?->id,
                'total_tersedia' => (int) $group->sum('tersedia'),
                'total_kapasitas' => (int) $group->sum('kapasitas'),
            ];
        });

        $defaultTariffId = old('tariff_id');
        if (!$defaultTariffId) {
            $availableTariff = $tariffs->first(fn ($t) => ($areasByTariff[$t->id]['total_tersedia'] ?? 0) > 0);
            $defaultTariffId = $availableTariff?->id ?? $tariffs->first()?->id;
        }

        $defaultAreaId = old('parking_area_id');
        if (!$defaultAreaId && $defaultTariffId && isset($areasByTariff[$defaultTariffId])) {
            $defaultAreaId = $areasByTariff[$defaultTariffId]['default_area_id'];
        }
    @endphp

    <div
        x-data="{
            plat: @js(strtoupper((string) old('plat_nomor', ''))),
            selectedTariffId: @js($defaultTariffId ? (string) $defaultTariffId : ''),
            selectedAreaId: @js($defaultAreaId ? (string) $defaultAreaId : ''),
            tariffAreaMap: @js($areasByTariff->map(fn ($v) => $v['default_area_id'] ? (string) $v['default_area_id'] : '')),
            selectTariff(tariffId) {
                this.selectedTariffId = String(tariffId);
                if (this.tariffAreaMap[this.selectedTariffId]) {
                    this.selectedAreaId = this.tariffAreaMap[this.selectedTariffId];
                }
            }
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
    >
        {{-- Left Column (7/12): Entry Form --}}
        <section class="lg:col-span-7 rounded-2xl bg-white border border-slate-200 p-6 sm:p-7 dark:bg-slate-900 dark:border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Formulir Gate Masuk</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Petugas aktif: {{ auth()->user()?->nama_lengkap }}</p>
                </div>
                <x-badge variant="primary" size="sm" :dot="true">Cetak Karcis Otomatis</x-badge>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                    <div class="flex items-center gap-2 font-semibold">
                        <x-icon name="alert" class="w-4 h-4 shrink-0" />
                        <span>Periksa kembali input kendaraan masuk:</span>
                    </div>
                    <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('petugas.storeMasuk') }}" method="POST" class="mt-6 space-y-6">
                @csrf

                {{-- License Plate Input + Live Preview --}}
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label for="plat_nomor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                            Nomor Plat Kendaraan
                        </label>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Pratinjau:</span>
                            <x-plate size="md">
                                <span x-text="plat.trim() !== '' ? plat.trim() : 'D 0000 XXX'"></span>
                            </x-plate>
                        </div>
                    </div>

                    <input
                        type="text"
                        name="plat_nomor"
                        id="plat_nomor"
                        x-model="plat"
                        @input="plat = plat.toUpperCase()"
                        placeholder="D 1234 ABC"
                        maxlength="20"
                        required
                        autofocus
                        autocomplete="off"
                        class="w-full rounded-xl border-2 px-4 py-4 font-mono text-2xl sm:text-3xl font-extrabold uppercase tracking-wider tabular-nums bg-slate-50 text-slate-900 placeholder:text-slate-400 border-slate-300 focus:border-blue-700 focus:bg-white focus:outline-none dark:bg-slate-950 dark:text-slate-50 dark:placeholder:text-slate-600 dark:border-slate-700 dark:focus:border-blue-500 dark:focus:bg-slate-900"
                    >
                    @error('plat_nomor')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        Huruf otomatis diubah menjadi kapital. Pastikan nomor plat sesuai STNK/fisik kendaraan.
                    </p>
                </div>

                {{-- Vehicle Type Radio Cards (tariff_id) --}}
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2.5">
                        Jenis Kendaraan &amp; Tarif
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach ($tariffs as $tariff)
                            @php
                                $slotSummary = $areasByTariff[$tariff->id] ?? ['total_tersedia' => 0, 'total_kapasitas' => 0];
                                $sisa = $slotSummary['total_tersedia'];
                                $kap = $slotSummary['total_kapasitas'];
                                $pct = $kap > 0 ? ($sisa / $kap) * 100 : 0;
                                $isFull = $sisa <= 0;
                                $isLow = !$isFull && $pct < 15;

                                $iconName = match (strtolower($tariff->kode)) {
                                    'motor' => 'motorcycle',
                                    'mobil' => 'car',
                                    default => 'truck',
                                };
                            @endphp
                            <label
                                @click="selectTariff('{{ $tariff->id }}')"
                                :class="selectedTariffId === '{{ $tariff->id }}'
                                    ? 'border-blue-700 bg-blue-50/70 ring-2 ring-blue-700/20 dark:border-blue-500 dark:bg-blue-950/40 dark:ring-blue-500/20'
                                    : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-800 dark:bg-slate-950/60 dark:hover:border-slate-700'"
                                class="relative flex flex-col justify-between rounded-xl border p-4 cursor-pointer transition-all"
                            >
                                <input
                                    type="radio"
                                    name="tariff_id"
                                    value="{{ $tariff->id }}"
                                    x-model="selectedTariffId"
                                    @change="selectTariff('{{ $tariff->id }}')"
                                    class="sr-only"
                                    required
                                >
                                <div class="flex items-start justify-between gap-2">
                                    <div
                                        :class="selectedTariffId === '{{ $tariff->id }}'
                                            ? 'bg-blue-700 text-white dark:bg-blue-600'
                                            : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'"
                                        class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 transition-colors"
                                    >
                                        <x-icon :name="$iconName" class="w-5 h-5" />
                                    </div>
                                    <span class="font-mono text-xs font-bold tabular-nums {{ $isFull ? 'text-rose-700 dark:text-rose-400' : ($isLow ? 'text-amber-700 dark:text-amber-400' : 'text-emerald-700 dark:text-emerald-400') }}">
                                        {{ $sisa }} slot
                                    </span>
                                </div>

                                <div class="mt-3">
                                    <p class="text-sm font-bold text-slate-900 dark:text-slate-50">
                                        {{ $tariff->nama_jenis }}
                                    </p>
                                    <p class="mt-0.5 font-mono text-xs font-semibold tabular-nums text-blue-700 dark:text-blue-400">
                                        Rp {{ number_format($tariff->tarif_per_jam, 0, ',', '.') }}/jam
                                    </p>
                                    @if ($tariff->tarif_maksimal_harian)
                                        <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            Maks Rp {{ number_format($tariff->tarif_maksimal_harian, 0, ',', '.') }}/hari
                                        </p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('tariff_id')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Area Selector (parking_area_id) --}}
                <div>
                    <label for="parking_area_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                        Zona / Area Parkir
                    </label>
                    <select
                        name="parking_area_id"
                        id="parking_area_id"
                        x-model="selectedAreaId"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 focus:border-blue-700 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                        <option value="" disabled>Pilih zona parkir</option>
                        @foreach ($areas as $area)
                            <option
                                value="{{ $area->id }}"
                                data-tariff-id="{{ $area->tariff_id }}"
                                @disabled($area->tersedia <= 0)
                            >
                                {{ $area->kode_area }} — {{ $area->nama_area }} (Sisa {{ $area->tersedia }}/{{ $area->kapasitas }})
                            </option>
                        @endforeach
                    </select>
                    @error('parking_area_id')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Optional Notes --}}
                <div>
                    <label for="catatan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                        Catatan Kendaraan <span class="font-normal normal-case text-slate-400">(opsional)</span>
                    </label>
                    <input
                        type="text"
                        name="catatan"
                        id="catatan"
                        value="{{ old('catatan') }}"
                        maxlength="255"
                        placeholder="Contoh: Helm 2 buah / bodi lecet sisi kiri"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-700 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-600 dark:focus:border-blue-500"
                    >
                    @error('catatan')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button
                        type="submit"
                        class="tactile-btn flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-xs cursor-pointer"
                    >
                        <x-icon name="ticket" class="w-5 h-5" />
                        <span>Catat Kendaraan Masuk</span>
                    </button>
                    <a
                        href="{{ route('petugas.dashboard') }}"
                        class="tactile-btn inline-flex items-center justify-center px-5 py-3.5 rounded-xl text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </section>

        {{-- Right Column (5/12): Live Zone Summary & Recent Check-ins --}}
        <aside class="lg:col-span-5 space-y-6">
            {{-- Zone Slot Summary --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 dark:bg-slate-900 dark:border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">Sisa Slot Zona Saat Ini</h3>
                    <span class="text-xs font-mono tabular-nums text-slate-500 dark:text-slate-400">Real-time</span>
                </div>

                <div class="space-y-3">
                    @foreach ($areas as $area)
                        @php
                            $kap = (int) $area->kapasitas;
                            $sisa = (int) $area->tersedia;
                            $okupansi = (int) $area->okupansi_persen;
                            $remPct = $kap > 0 ? ($sisa / $kap) * 100 : 0;
                            $isFull = $sisa <= 0;
                            $isLow = !$isFull && $remPct < 15;
                            $barClass = $isFull ? 'bg-rose-600' : ($isLow ? 'bg-amber-500' : 'bg-blue-700 dark:bg-blue-500');
                        @endphp
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-950/50">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-slate-900 dark:text-slate-100">
                                    <span class="font-mono text-slate-500 dark:text-slate-400">{{ $area->kode_area }}</span>
                                    {{ $area->nama_area }}
                                </span>
                                <span class="font-mono font-bold tabular-nums {{ $isFull ? 'text-rose-700 dark:text-rose-400' : ($isLow ? 'text-amber-700 dark:text-amber-400' : 'text-emerald-700 dark:text-emerald-400') }}">
                                    {{ $sisa }}/{{ $kap }}
                                </span>
                            </div>
                            <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full {{ $barClass }}" style="width: {{ min(100, max(0, $okupansi)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Check-ins --}}
            <div class="rounded-2xl bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">Kendaraan Masuk Terakhir</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Klik untuk cetak ulang karcis</p>
                    </div>
                    <x-icon name="ticket" class="w-4 h-4 text-slate-400" />
                </div>

                @if ($recentMasuk->isEmpty())
                    <x-empty-state
                        icon="ticket"
                        title="Belum ada riwayat masuk"
                        description="Tiket kendaraan masuk terbaru akan muncul di sini."
                    />
                @else
                    <ul class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($recentMasuk as $item)
                            <li class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-2">
                                        <x-plate :number="$item->kendaraan?->plat_nomor ?? '-'" size="sm" />
                                        <span class="font-mono text-xs tabular-nums text-slate-500 dark:text-slate-400 truncate">
                                            {{ $item->kode_tiket }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-600 dark:text-slate-400 flex items-center gap-2">
                                        <span>{{ $item->tarif?->nama_jenis ?? '-' }}</span>
                                        <span aria-hidden="true">•</span>
                                        <span class="font-mono tabular-nums">{{ $item->waktu_masuk?->format('H:i') }} WIB</span>
                                    </div>
                                </div>
                                <a
                                    href="{{ route('petugas.cetakKarcis', $item) }}"
                                    class="tactile-btn shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    <x-icon name="printer" class="w-3.5 h-3.5" />
                                    <span>Karcis</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
@endsection
