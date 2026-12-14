@extends('layouts.app')

@section('title', 'Kendaraan Keluar')
@section('page_title', 'Kasir Keluar — Pembayaran Tunai')
@section('page_subtitle', 'Cari tiket atau plat nomor untuk hitung durasi dan konfirmasi pembayaran tunai')

@section('header_actions')
    <a
        href="{{ route('petugas.dashboard') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="chevron-left" class="w-4 h-4" />
        <span>Kembali ke Pos</span>
    </a>
    <a
        href="{{ route('petugas.masuk') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 shadow-xs"
    >
        <x-icon name="arrow-in" class="w-4 h-4" />
        <span>Kendaraan Masuk</span>
    </a>
@endsection

@section('content')
    @php
        $vehicleRows = $activeVehicles->map(function ($v) {
            return [
                'id' => $v->id,
                'kode_tiket' => strtoupper((string) $v->kode_tiket),
                'plat_nomor' => strtoupper((string) ($v->kendaraan?->plat_nomor ?? '-')),
                'jenis' => $v->tarif?->nama_jenis ?? '-',
                'kode_area' => $v->area?->kode_area ?? '-',
                'nama_area' => $v->area?->nama_area ?? '-',
                'waktu_masuk' => $v->waktu_masuk?->format('d/m H:i') ?? '-',
                'select_url' => route('petugas.keluar', ['transaksi_id' => $v->id]),
            ];
        })->values();
    @endphp

    <div
        x-data="{
            filterQuery: @js(strtoupper((string) ($cari ?? ''))),
            selectedId: @js($transaksi?->id),
            vehicles: @js($vehicleRows),
            get filteredVehicles() {
                const q = this.filterQuery.trim().toUpperCase();
                if (!q) return this.vehicles;
                return this.vehicles.filter(v =>
                    v.plat_nomor.includes(q) || v.kode_tiket.includes(q)
                );
            }
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
    >
        {{-- Left Column (7/12): Search & Active Vehicles List --}}
        <section class="lg:col-span-7 space-y-5">
            {{-- Search Card --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 dark:bg-slate-900 dark:border-slate-800">
                <form action="{{ route('petugas.keluar') }}" method="GET" class="space-y-3">
                    <label for="cari" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                        Cari Kode Tiket atau Plat Nomor
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                name="cari"
                                id="cari"
                                x-model="filterQuery"
                                @input="filterQuery = filterQuery.toUpperCase()"
                                value="{{ $cari }}"
                                placeholder="Contoh: PKR-261215-0001 atau D 1234 ABC"
                                autocomplete="off"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-4 py-3 font-mono text-sm font-bold uppercase tracking-wider text-slate-900 placeholder:font-sans placeholder:font-normal placeholder:normal-case placeholder:tracking-normal placeholder:text-slate-400 focus:border-blue-700 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-50 dark:placeholder:text-slate-600 dark:focus:border-blue-500"
                            >
                        </div>
                        <button
                            type="submit"
                            class="tactile-btn inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer"
                        >
                            <x-icon name="search" class="w-4 h-4" />
                            <span>Cari</span>
                        </button>
                        @if ($cari || $transaksi)
                            <a
                                href="{{ route('petugas.keluar') }}"
                                class="tactile-btn inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                            >
                                <x-icon name="refresh" class="w-4 h-4" />
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>

                @if ($cari && !$transaksi)
                    <div role="alert" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs font-medium text-amber-900 dark:border-amber-800/80 dark:bg-amber-950/60 dark:text-amber-300 flex items-center gap-2">
                        <x-icon name="alert" class="w-4 h-4 shrink-0" />
                        <span>Tidak ditemukan kendaraan aktif dengan kata kunci <strong class="font-mono">{{ $cari }}</strong>. Pilih dari daftar kendaraan aktif di bawah.</span>
                    </div>
                @endif
            </div>

            {{-- Active Vehicles List (1-click Select + Instant Alpine Filter) --}}
            <div class="rounded-2xl bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Daftar Kendaraan Sedang Parkir</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Klik baris kendaraan untuk menghitung biaya parkir</p>
                    </div>
                    <x-badge variant="neutral" size="sm">
                        <span class="font-mono tabular-nums" x-text="filteredVehicles.length"></span>&nbsp;unit
                    </x-badge>
                </div>

                @if ($activeVehicles->isEmpty())
                    <x-empty-state
                        icon="car"
                        title="Tidak ada kendaraan sedang parkir"
                        description="Semua kendaraan sudah keluar atau belum ada transaksi masuk."
                    />
                @else
                    <div class="divide-y divide-slate-200 dark:divide-slate-800 max-h-[540px] overflow-y-auto">
                        <template x-for="v in filteredVehicles" :key="v.id">
                            <a
                                :href="v.select_url"
                                :class="selectedId === v.id
                                    ? 'bg-blue-50/90 border-l-4 border-l-blue-700 dark:bg-blue-950/40 dark:border-l-blue-500'
                                    : 'hover:bg-slate-50 dark:hover:bg-slate-800/40 border-l-4 border-l-transparent'"
                                class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 transition-colors block"
                            >
                                <div class="flex items-center gap-3 min-w-0">
                                    <span
                                        class="inline-flex items-center justify-center font-mono font-bold tracking-wider uppercase tabular-nums whitespace-nowrap border bg-white text-slate-900 border-slate-300 shadow-[inset_0_-1px_0_rgba(15,23,42,0.08)] dark:bg-slate-950 dark:text-slate-50 dark:border-slate-700 px-2.5 py-1 text-xs sm:text-sm rounded-md"
                                        x-text="v.plat_nomor"
                                    ></span>
                                    <div class="min-w-0">
                                        <p class="font-mono text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300" x-text="v.kode_tiket"></p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                            <span x-text="v.jenis"></span>
                                            <span aria-hidden="true">•</span>
                                            <span class="font-mono" x-text="v.kode_area"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 ml-auto">
                                    <div class="text-right">
                                        <p class="text-[11px] uppercase tracking-wider text-slate-400 dark:text-slate-500">Masuk</p>
                                        <p class="font-mono text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300" x-text="v.waktu_masuk"></p>
                                    </div>
                                    <span
                                        :class="selectedId === v.id
                                            ? 'bg-blue-700 text-white'
                                            : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold"
                                        x-text="selectedId === v.id ? 'Dipilih' : 'Pilih'"
                                    ></span>
                                </div>
                            </a>
                        </template>

                        <div x-show="filteredVehicles.length === 0" x-cloak class="px-6 py-10 text-center">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tidak ada kendaraan cocok</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Ubah kata kunci pencarian plat atau kode tiket.</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Right Column (5/12): Billing Summary + Cash-Only Calculator --}}
        <section class="lg:col-span-5">
            @if (!$transaksi || !$calc)
                <div class="rounded-2xl bg-white border border-slate-200 p-6 dark:bg-slate-900 dark:border-slate-800">
                    <x-empty-state
                        icon="cash"
                        title="Belum ada kendaraan dipilih"
                        description="Cari tiket atau klik salah satu kendaraan parkir di sebelah kiri untuk membuka kalkulator pembayaran tunai."
                    />
                </div>
            @else
                @php
                    $dendaNominal = (int) ($setting->denda_karcis_hilang ?? 20000);
                    $biayaParkir = (int) $calc['biaya_parkir'];
                    $tarifSnapshot = (int) ($transaksi->tarif_per_jam_snapshot ?: ($transaksi->tarif?->tarif_per_jam ?? 0));
                    $initialKarcisHilang = (bool) old('karcis_hilang', false);
                    $initialUang = old('uang_diterima', '');
                @endphp

                <div
                    x-data="{
                        biayaParkir: {{ $biayaParkir }},
                        dendaNominal: {{ $dendaNominal }},
                        karcisHilang: @js($initialKarcisHilang),
                        uangDiterima: @js($initialUang === null ? '' : (string) $initialUang),
                        get dendaAktif() {
                            return this.karcisHilang ? this.dendaNominal : 0;
                        },
                        get totalBayar() {
                            return this.biayaParkir + this.dendaAktif;
                        },
                        get uangNumeric() {
                            const val = Number(this.uangDiterima);
                            return Number.isFinite(val) && val >= 0 ? val : 0;
                        },
                        get isSufficient() {
                            return this.uangDiterima !== '' && this.uangNumeric >= this.totalBayar;
                        },
                        get selisih() {
                            return this.uangNumeric - this.totalBayar;
                        },
                        setCash(amount) {
                            this.uangDiterima = String(amount);
                        },
                        formatRp(val) {
                            if (typeof window.formatRupiah === 'function') {
                                return window.formatRupiah(val);
                            }
                            return 'Rp ' + Math.round(Math.abs(Number(val) || 0)).toLocaleString('id-ID');
                        }
                    }"
                    class="rounded-2xl bg-white border border-slate-200 p-6 dark:bg-slate-900 dark:border-slate-800 space-y-5"
                >
                    {{-- Header & Cash Only Badge --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-200 dark:border-slate-800">
                        <div>
                            <p class="text-xs font-mono font-semibold tabular-nums text-slate-500 dark:text-slate-400">
                                {{ $transaksi->kode_tiket }}
                            </p>
                            <div class="mt-1.5">
                                <x-plate :number="$transaksi->kendaraan?->plat_nomor ?? '-'" size="lg" />
                            </div>
                        </div>
                        <x-badge variant="success" size="md" :dot="true">Pembayaran Tunai (Cash Only)</x-badge>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Billing Details --}}
                    <div class="grid grid-cols-2 gap-3 text-xs rounded-xl bg-slate-50 border border-slate-200/80 p-4 dark:bg-slate-950/60 dark:border-slate-800">
                        <div>
                            <span class="text-slate-500 dark:text-slate-400">Jenis / Zona</span>
                            <p class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">
                                {{ $transaksi->tarif?->nama_jenis ?? '-' }} ({{ $transaksi->area?->kode_area ?? '-' }})
                            </p>
                        </div>
                        <div>
                            <span class="text-slate-500 dark:text-slate-400">Tarif Dasar</span>
                            <p class="mt-0.5 font-mono font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                Rp {{ number_format($tarifSnapshot, 0, ',', '.') }}/jam
                            </p>
                        </div>
                        <div>
                            <span class="text-slate-500 dark:text-slate-400">Waktu Masuk</span>
                            <p class="mt-0.5 font-mono font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $transaksi->waktu_masuk?->format('d/m/Y H:i') }} WIB
                            </p>
                        </div>
                        <div>
                            <span class="text-slate-500 dark:text-slate-400">Waktu Keluar</span>
                            <p class="mt-0.5 font-mono font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $waktuKeluar->format('d/m/Y H:i') }} WIB
                            </p>
                        </div>
                        <div class="col-span-2 pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <span class="text-slate-500 dark:text-slate-400">Durasi Parkir</span>
                            <span class="font-mono font-bold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $calc['durasi_jam'] }} jam ({{ $calc['durasi_menit'] }} menit)
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('petugas.storeKeluar', $transaksi) }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Lost Ticket Checkbox --}}
                        <label class="flex items-start justify-between gap-3 rounded-xl border border-slate-200 p-3.5 cursor-pointer hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/40 transition-colors">
                            <span class="flex items-start gap-3">
                                <input
                                    type="checkbox"
                                    name="karcis_hilang"
                                    value="1"
                                    x-model="karcisHilang"
                                    class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600 dark:border-slate-600 dark:bg-slate-900"
                                >
                                <span>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        Karcis Hilang
                                    </span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400">
                                        Tambahkan denda karcis hilang ke total tagihan
                                    </span>
                                </span>
                            </span>
                            <span class="font-mono text-xs font-bold tabular-nums text-amber-700 dark:text-amber-400 whitespace-nowrap">
                                +Rp {{ number_format($dendaNominal, 0, ',', '.') }}
                            </span>
                        </label>

                        {{-- Fee Breakdown & Total --}}
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-950/60 space-y-2 text-sm">
                            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
                                <span>Biaya Parkir</span>
                                <span class="font-mono font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                    Rp {{ number_format($biayaParkir, 0, ',', '.') }}
                                </span>
                            </div>
                            <div x-show="karcisHilang" x-cloak class="flex items-center justify-between text-amber-700 dark:text-amber-400">
                                <span>Denda Karcis Hilang</span>
                                <span class="font-mono font-semibold tabular-nums" x-text="formatRp(dendaAktif)"></span>
                            </div>
                            <div class="pt-2.5 border-t border-dashed border-slate-300 dark:border-slate-700 flex items-baseline justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                    Total Tagihan Tunai
                                </span>
                                <span
                                    class="font-mono text-2xl sm:text-3xl font-extrabold tabular-nums text-slate-900 dark:text-slate-50"
                                    x-text="formatRp(totalBayar)"
                                ></span>
                            </div>
                        </div>

                        {{-- Quick Cash Preset Buttons --}}
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Nominal Cepat Tunai
                            </span>
                            <div class="grid grid-cols-3 gap-2">
                                <button
                                    type="button"
                                    @click="setCash(totalBayar)"
                                    :class="uangNumeric === totalBayar && uangDiterima !== ''
                                        ? 'border-blue-700 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-950/60 dark:text-blue-300'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700'"
                                    class="px-3 py-2 rounded-lg border text-xs font-bold cursor-pointer"
                                >
                                    Uang Pas
                                </button>
                                @foreach ([5000 => '5.000', 10000 => '10.000', 20000 => '20.000', 50000 => '50.000', 100000 => '100.000'] as $nominal => $label)
                                    <button
                                        type="button"
                                        @click="setCash({{ $nominal }})"
                                        :class="uangNumeric === {{ $nominal }}
                                            ? 'border-blue-700 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-950/60 dark:text-blue-300'
                                            : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700'"
                                        class="px-3 py-2 rounded-lg border font-mono text-xs font-bold tabular-nums cursor-pointer"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Uang Diterima Input --}}
                        <div>
                            <label for="uang_diterima" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Uang Diterima (Rp)
                            </label>
                            <input
                                type="number"
                                name="uang_diterima"
                                id="uang_diterima"
                                x-model="uangDiterima"
                                min="0"
                                step="1"
                                required
                                placeholder="Masukkan nominal tunai dari pengendara"
                                class="w-full rounded-xl border-2 border-slate-300 bg-slate-50 px-4 py-3 font-mono text-xl font-extrabold tabular-nums text-slate-900 placeholder:font-sans placeholder:text-sm placeholder:font-normal placeholder:text-slate-400 focus:border-blue-700 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-50 dark:focus:border-blue-500"
                            >
                            @error('uang_diterima')
                                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Live Kembalian Readout --}}
                        <div
                            x-show="isSufficient"
                            x-cloak
                            class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between gap-3 dark:border-emerald-800/80 dark:bg-emerald-950/60"
                        >
                            <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300">
                                <x-icon name="check" class="w-5 h-5 shrink-0" />
                                <span class="text-xs font-bold uppercase tracking-wider">Kembalian</span>
                            </div>
                            <span
                                class="font-mono text-xl font-extrabold tabular-nums text-emerald-800 dark:text-emerald-300"
                                x-text="formatRp(selisih)"
                            ></span>
                        </div>

                        <div
                            x-show="!isSufficient"
                            x-cloak
                            class="rounded-xl border border-rose-200 bg-rose-50 p-4 flex items-center justify-between gap-3 dark:border-rose-800/80 dark:bg-rose-950/60"
                        >
                            <div class="flex items-center gap-2 text-rose-800 dark:text-rose-300">
                                <x-icon name="alert" class="w-5 h-5 shrink-0" />
                                <span class="text-xs font-bold uppercase tracking-wider">
                                    <span x-text="uangDiterima === '' ? 'Belum Ada Nominal' : 'Uang Kurang'"></span>
                                </span>
                            </div>
                            <span
                                class="font-mono text-base font-extrabold tabular-nums text-rose-800 dark:text-rose-300"
                                x-text="formatRp(Math.abs(selisih))"
                            ></span>
                        </div>

                        {{-- Optional Catatan --}}
                        <div>
                            <label for="catatan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                                Catatan <span class="font-normal normal-case text-slate-400">(opsional)</span>
                            </label>
                            <input
                                type="text"
                                name="catatan"
                                id="catatan"
                                value="{{ old('catatan', $transaksi->catatan) }}"
                                maxlength="255"
                                placeholder="Catatan transaksi keluar (opsional)"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-700 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-600 dark:focus:border-blue-500"
                            >
                        </div>

                        {{-- Submit CTA --}}
                        <button
                            type="submit"
                            :disabled="!isSufficient"
                            class="tactile-btn w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-sm font-bold bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer shadow-xs"
                        >
                            <x-icon name="cash" class="w-5 h-5" />
                            <span>Konfirmasi Bayar Tunai</span>
                        </button>
                    </form>
                </div>
            @endif
        </section>
    </div>
@endsection
