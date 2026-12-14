@extends('layouts.app')

@section('title', 'Tarif & Zona Parkir')
@section('page_title', 'Pengaturan Tarif & Zona')
@section('page_subtitle', 'Konfigurasi identitas lokasi, aturan denda karcis, tarif per jam, dan kapasitas zona')

@section('content')
    <form action="{{ route('pengaturan.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div role="alert" class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200 flex items-start gap-3">
                <x-icon name="alert" class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" />
                <div class="text-sm">
                    <p class="font-semibold">Periksa kembali isian formulir pengaturan:</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Section 1: Identitas & Aturan Operasional (5 cols) --}}
            <section class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-5 dark:bg-slate-900 dark:border-slate-800">
                <div class="pb-4 border-b border-slate-200 dark:border-slate-800">
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                        Identitas & Aturan Karcis
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Informasi ini dicetak pada header karcis masuk dan struk tunai
                    </p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="nama_lokasi" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                            Nama Lokasi Parkir <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="nama_lokasi"
                            name="nama_lokasi"
                            type="text"
                            value="{{ old('nama_lokasi', $setting->nama_lokasi) }}"
                            required
                            maxlength="120"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has('nama_lokasi') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                        >
                        @error('nama_lokasi')
                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_lokasi" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                            Alamat Lokasi <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="alamat_lokasi"
                            name="alamat_lokasi"
                            type="text"
                            value="{{ old('alamat_lokasi', $setting->alamat_lokasi) }}"
                            required
                            maxlength="255"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has('alamat_lokasi') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                        >
                        @error('alamat_lokasi')
                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telepon_lokasi" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                            Nomor Telepon Pos
                        </label>
                        <input
                            id="telepon_lokasi"
                            name="telepon_lokasi"
                            type="text"
                            value="{{ old('telepon_lokasi', $setting->telepon_lokasi) }}"
                            maxlength="30"
                            placeholder="Contoh: (022) 720-4510"
                            class="w-full px-3.5 py-2.5 text-sm font-mono rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('telepon_lokasi') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                        >
                        @error('telepon_lokasi')
                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="denda_karcis_hilang" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Denda Karcis Hilang <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center font-mono text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    Rp
                                </span>
                                <input
                                    id="denda_karcis_hilang"
                                    name="denda_karcis_hilang"
                                    type="number"
                                    min="0"
                                    max="10000000"
                                    step="500"
                                    value="{{ old('denda_karcis_hilang', $setting->denda_karcis_hilang) }}"
                                    required
                                    class="w-full pl-9 pr-3 py-2.5 text-sm font-mono tabular-nums rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has('denda_karcis_hilang') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                >
                            </div>
                            @error('denda_karcis_hilang')
                                <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="grace_period_menit" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Toleransi Keluar <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="grace_period_menit"
                                    name="grace_period_menit"
                                    type="number"
                                    min="0"
                                    max="1440"
                                    value="{{ old('grace_period_menit', $setting->grace_period_menit) }}"
                                    required
                                    class="w-full pl-3.5 pr-14 py-2.5 text-sm font-mono tabular-nums rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has('grace_period_menit') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                >
                                <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-medium text-slate-500 dark:text-slate-400">
                                    menit
                                </span>
                            </div>
                            @error('grace_period_menit')
                                <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="catatan_karcis" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                            Catatan Footer Karcis
                        </label>
                        <textarea
                            id="catatan_karcis"
                            name="catatan_karcis"
                            rows="3"
                            maxlength="1000"
                            placeholder="Pesan singkat di bagian bawah karcis thermal"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('catatan_karcis') ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                        >{{ old('catatan_karcis', $setting->catatan_karcis) }}</textarea>
                        @error('catatan_karcis')
                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Section 2: Tarif & Kapasitas Zona (7 cols) --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Tarif per Jenis Kendaraan --}}
                <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4 dark:bg-slate-900 dark:border-slate-800">
                    <div class="pb-4 border-b border-slate-200 dark:border-slate-800">
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Tarif Parkir per Jenis Kendaraan
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Perubahan tarif berlaku untuk kendaraan yang masuk setelah pengaturan disimpan
                        </p>
                    </div>

                    <div class="space-y-4">
                        @foreach ($tariffs as $tariff)
                            @php
                                $vehicleIcon = match ($tariff->kode) {
                                    'motor' => 'motorcycle',
                                    'lainnya' => 'truck',
                                    default => 'car',
                                };
                            @endphp
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-950/50">
                                <div class="flex items-center justify-between gap-3 mb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-blue-700 flex items-center justify-center dark:bg-slate-900 dark:border-slate-700 dark:text-blue-400">
                                            <x-icon :name="$vehicleIcon" class="w-4 h-4" />
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900 dark:text-slate-100">
                                                {{ $tariff->nama_jenis }}
                                            </p>
                                            <p class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Kode: {{ $tariff->kode }}
                                            </p>
                                        </div>
                                    </div>
                                    <x-badge :variant="$tariff->aktif ? 'success' : 'neutral'" size="sm">
                                        {{ $tariff->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="tarif_{{ $tariff->id }}_jam" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                            Tarif per Jam <span class="text-rose-600">*</span>
                                        </label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center font-mono text-xs font-semibold text-slate-500 dark:text-slate-400">
                                                Rp
                                            </span>
                                            <input
                                                id="tarif_{{ $tariff->id }}_jam"
                                                name="tarif[{{ $tariff->id }}][tarif_per_jam]"
                                                type="number"
                                                min="0"
                                                max="10000000"
                                                step="500"
                                                value="{{ old("tarif.{$tariff->id}.tarif_per_jam", $tariff->tarif_per_jam) }}"
                                                required
                                                class="w-full pl-9 pr-3 py-2 text-sm font-mono tabular-nums rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has("tarif.{$tariff->id}.tarif_per_jam") ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                            >
                                        </div>
                                        @error("tarif.{$tariff->id}.tarif_per_jam")
                                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="tarif_{{ $tariff->id }}_maks" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                            Batas Maksimal Harian <span class="font-normal text-slate-400">(opsional)</span>
                                        </label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center font-mono text-xs font-semibold text-slate-500 dark:text-slate-400">
                                                Rp
                                            </span>
                                            <input
                                                id="tarif_{{ $tariff->id }}_maks"
                                                name="tarif[{{ $tariff->id }}][tarif_maksimal_harian]"
                                                type="number"
                                                min="0"
                                                max="50000000"
                                                step="1000"
                                                value="{{ old("tarif.{$tariff->id}.tarif_maksimal_harian", $tariff->tarif_maksimal_harian) }}"
                                                placeholder="Tanpa batas"
                                                class="w-full pl-9 pr-3 py-2 text-sm font-mono tabular-nums rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has("tarif.{$tariff->id}.tarif_maksimal_harian") ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                            >
                                        </div>
                                        @error("tarif.{$tariff->id}.tarif_maksimal_harian")
                                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Kapasitas Zona Parkir --}}
                <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4 dark:bg-slate-900 dark:border-slate-800">
                    <div class="pb-4 border-b border-slate-200 dark:border-slate-800">
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Kapasitas Zona Parkir
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Kapasitas tidak boleh lebih kecil dari jumlah kendaraan yang sedang terparkir
                        </p>
                    </div>

                    <div class="space-y-4">
                        @foreach ($areas as $area)
                            @php
                                $initialCap = (int) old("area.{$area->id}.kapasitas", $area->kapasitas);
                                $terisiNow = (int) $area->terisi;
                                $minCap = max(1, $terisiNow);
                            @endphp
                            <div
                                x-data="{
                                    kapasitas: {{ $initialCap }},
                                    terisi: {{ $terisiNow }},
                                    get tersedia() {
                                        const cap = parseInt(this.kapasitas, 10);
                                        if (isNaN(cap)) return 0;
                                        return Math.max(0, cap - this.terisi);
                                    },
                                    get persen() {
                                        const cap = parseInt(this.kapasitas, 10);
                                        if (!cap || cap <= 0) return 0;
                                        return Math.min(100, Math.round((this.terisi / cap) * 100));
                                    }
                                }"
                                class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-950/50 space-y-3"
                            >
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded font-mono text-xs font-bold bg-slate-200/80 text-slate-800 dark:bg-slate-800 dark:text-slate-200">
                                            {{ $area->kode_area }}
                                        </span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">
                                            Jenis: <strong class="text-slate-700 dark:text-slate-300">{{ $area->tarif?->nama_jenis ?? '-' }}</strong>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-mono tabular-nums">
                                        <span class="text-slate-600 dark:text-slate-400">
                                            Terisi: <strong class="text-slate-900 dark:text-slate-100">{{ number_format($terisiNow, 0, ',', '.') }}</strong>
                                        </span>
                                        <span class="text-emerald-700 dark:text-emerald-400">
                                            Tersedia: <strong x-text="tersedia.toLocaleString('id-ID')"></strong>
                                        </span>
                                        <span class="text-slate-500 dark:text-slate-400" x-text="'(' + persen + '%)'"></span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                    <div class="sm:col-span-7">
                                        <label for="area_{{ $area->id }}_nama" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                            Nama Zona <span class="text-rose-600">*</span>
                                        </label>
                                        <input
                                            id="area_{{ $area->id }}_nama"
                                            name="area[{{ $area->id }}][nama_area]"
                                            type="text"
                                            value="{{ old("area.{$area->id}.nama_area", $area->nama_area) }}"
                                            required
                                            maxlength="80"
                                            class="w-full px-3 py-2 text-sm rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has("area.{$area->id}.nama_area") ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                        >
                                        @error("area.{$area->id}.nama_area")
                                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="sm:col-span-5">
                                        <label for="area_{{ $area->id }}_kapasitas" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                            Kapasitas Slot <span class="text-rose-600">*</span>
                                        </label>
                                        <input
                                            id="area_{{ $area->id }}_kapasitas"
                                            name="area[{{ $area->id }}][kapasitas]"
                                            type="number"
                                            x-model.number="kapasitas"
                                            min="{{ $minCap }}"
                                            max="100000"
                                            required
                                            class="w-full px-3 py-2 text-sm font-mono tabular-nums rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has("area.{$area->id}.kapasitas") ? 'border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                                        >
                                        <p class="mt-1 text-[11px] font-mono tabular-nums text-slate-500 dark:text-slate-400">
                                            Minimal {{ number_format($terisiNow, 0, ',', '.') }} slot (sedang terisi)
                                        </p>
                                        @error("area.{$area->id}.kapasitas")
                                            <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>

        {{-- Save Footer Bar --}}
        <div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 dark:bg-slate-900 dark:border-slate-800">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Terakhir diperbarui:
                <span class="font-mono tabular-nums font-medium text-slate-700 dark:text-slate-300">
                    {{ $setting->updated_at ? $setting->updated_at->format('d/m/Y H:i') : 'Pengaturan Awal' }}
                </span>
            </p>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
            >
                <x-icon name="check" class="w-4 h-4" />
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </form>
@endsection
