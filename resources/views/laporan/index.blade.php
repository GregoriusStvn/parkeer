@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan Keuangan Tunai')
@section('page_subtitle', 'Rekapitulasi pendapatan parkir, denda karcis hilang, dan buku kas transaksi')

@section('header_actions')
    <button
        type="button"
        onclick="window.print()"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="printer" class="w-4 h-4" />
        <span>Cetak Laporan</span>
    </button>
    <a
        href="{{ route('laporan.export', request()->query()) }}"
        class="tactile-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
    >
        <x-icon name="download" class="w-4 h-4" />
        <span>Unduh CSV</span>
    </a>
@endsection

@section('content')
    @php
        $periodeAktif = $filters['periode'] ?? '7_hari';
        $tanggalMulai = $filters['tanggal_mulai'] ?? now()->subDays(6)->format('Y-m-d');
        $tanggalSelesai = $filters['tanggal_selesai'] ?? now()->format('Y-m-d');
        $tariffIdAktif = $filters['tariff_id'] ?? null;
        $petugasIdAktif = $filters['petugas_id'] ?? null;

        $presets = [
            'hari_ini' => 'Hari Ini',
            '7_hari' => '7 Hari',
            '30_hari' => '30 Hari',
            'custom' => 'Kustom',
        ];

        $totalPendapatan = (int) ($summary['total_pendapatan'] ?? 0);
        $totalTransaksi = (int) ($summary['total_transaksi'] ?? 0);
        $totalDenda = (int) ($summary['total_denda'] ?? 0);
        $rataMenit = (int) ($summary['rata_rata_durasi'] ?? 0);
        $totalAktif = (int) ($summary['total_kendaraan_aktif'] ?? 0);

        $durasiJamPart = intdiv($rataMenit, 60);
        $durasiSisaMenit = $rataMenit % 60;
        $rataDurasiLabel = $rataMenit <= 0
            ? '0 mnt'
            : ($durasiJamPart > 0 ? "{$durasiJamPart} j {$durasiSisaMenit} mnt" : "{$rataMenit} mnt");

        $breakdownLabels = collect($byTariff)->pluck('nama_jenis')->values();
        $breakdownRevenue = collect($byTariff)->pluck('pendapatan')->values();
        $breakdownCounts = collect($byTariff)->pluck('jumlah')->values();
    @endphp

    <div class="space-y-6">
        {{-- Print-Only Official Report Header --}}
        <div class="hidden print:block border-b-2 border-slate-900 pb-4 mb-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-600">PARKEER — Laporan Keuangan Tunai</p>
                    <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $setting->nama_lokasi }}</h2>
                    <p class="text-xs text-slate-600">{{ $setting->alamat_lokasi }} @if($setting->telepon_lokasi) · Telp {{ $setting->telepon_lokasi }} @endif</p>
                </div>
                <div class="text-right text-xs font-mono tabular-nums text-slate-700">
                    <p>Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}</p>
                    <p class="mt-0.5">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</p>
                </div>
            </div>
        </div>

        {{-- Filter Bar (Hidden on Print) --}}
        <section
            x-data="{ periode: @js($periodeAktif) }"
            aria-label="Filter Laporan Keuangan"
            class="no-print bg-white border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4 dark:bg-slate-900 dark:border-slate-800"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mr-1">
                        Periode:
                    </span>
                    @foreach ($presets as $key => $label)
                        @if ($key !== 'custom')
                            <a
                                href="{{ route('laporan.index', array_filter([
                                    'periode' => $key,
                                    'tariff_id' => $tariffIdAktif,
                                    'petugas_id' => $petugasIdAktif,
                                ])) }}"
                                @class([
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors',
                                    'bg-blue-700 text-white border-blue-700 dark:bg-blue-600 dark:border-blue-600' => $periodeAktif === $key,
                                    'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900 dark:bg-slate-800/70 dark:text-slate-300 dark:border-slate-700 dark:hover:bg-slate-800' => $periodeAktif !== $key,
                                ])
                            >
                                {{ $label }}
                            </a>
                        @else
                            <button
                                type="button"
                                @click="periode = 'custom'"
                                :class="periode === 'custom'
                                    ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-600 dark:border-blue-600'
                                    : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900 dark:bg-slate-800/70 dark:text-slate-300 dark:border-slate-700 dark:hover:bg-slate-800'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors"
                            >
                                {{ $label }}
                            </button>
                        @endif
                    @endforeach
                </div>

                <div class="text-xs font-mono tabular-nums text-slate-500 dark:text-slate-400">
                    Rentang aktif: <strong class="text-slate-800 dark:text-slate-200">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}</strong> s/d <strong class="text-slate-800 dark:text-slate-200">{{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}</strong>
                </div>
            </div>

            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end pt-3 border-t border-slate-200 dark:border-slate-800">
                <input type="hidden" name="periode" :value="periode">

                <div class="lg:col-span-3">
                    <label for="tanggal_mulai" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Tanggal Mulai
                    </label>
                    <input
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        type="date"
                        value="{{ $tanggalMulai }}"
                        @change="periode = 'custom'"
                        class="w-full px-3 py-2 text-sm font-mono tabular-nums rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="tanggal_selesai" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Tanggal Selesai
                    </label>
                    <input
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        type="date"
                        value="{{ $tanggalSelesai }}"
                        @change="periode = 'custom'"
                        class="w-full px-3 py-2 text-sm font-mono tabular-nums rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="tariff_id" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Jenis Kendaraan
                    </label>
                    <select
                        id="tariff_id"
                        name="tariff_id"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                        <option value="">Semua Jenis</option>
                        @foreach ($tariffs as $t)
                            <option value="{{ $t->id }}" @selected((string) $tariffIdAktif === (string) $t->id)>
                                {{ $t->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="petugas_id" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                        Petugas Kasir
                    </label>
                    <select
                        id="petugas_id"
                        name="petugas_id"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500"
                    >
                        <option value="">Semua Petugas</option>
                        @foreach ($petugasList as $p)
                            <option value="{{ $p->id }}" @selected((string) $petugasIdAktif === (string) $p->id)>
                                {{ $p->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button
                        type="submit"
                        class="flex-1 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                    >
                        Filter
                    </button>
                    @if ($periodeAktif !== '7_hari' || $tariffIdAktif || $petugasIdAktif)
                        <a
                            href="{{ route('laporan.index') }}"
                            class="px-3 py-2 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- Hairline 4-KPI Strip --}}
        <section aria-label="Ringkasan Keuangan" class="print-card-clean bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-800">
                <div class="p-5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Total Pendapatan Tunai
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center dark:bg-blue-950/70 dark:text-blue-400 no-print">
                            <x-icon name="cash" class="w-4 h-4" />
                        </span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Akumulasi biaya parkir dan denda
                    </p>
                </div>

                <div class="p-5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Transaksi Selesai
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center dark:bg-emerald-950/70 dark:text-emerald-400 no-print">
                            <x-icon name="ticket" class="w-4 h-4" />
                        </span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        <span class="font-mono tabular-nums font-semibold text-slate-700 dark:text-slate-300">{{ number_format($totalAktif, 0, ',', '.') }}</span> kendaraan masih terparkir saat ini
                    </p>
                </div>

                <div class="p-5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Total Denda Karcis
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center dark:bg-amber-950/70 dark:text-amber-400 no-print">
                            <x-icon name="alert" class="w-4 h-4" />
                        </span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Kontribusi denda karcis hilang
                    </p>
                </div>

                <div class="p-5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Rata-rata Durasi
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center dark:bg-slate-800 dark:text-slate-300 no-print">
                            <x-icon name="clock" class="w-4 h-4" />
                        </span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                        {{ $rataDurasiLabel }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-mono tabular-nums">
                        {{ number_format($rataMenit, 0, ',', '.') }} menit per kendaraan
                    </p>
                </div>
            </div>
        </section>

        {{-- Dual Chart.js Analytics Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Revenue Trend Chart (8 cols) --}}
            <section class="lg:col-span-8 print-card-clean bg-white border border-slate-200 rounded-xl p-5 sm:p-6 dark:bg-slate-900 dark:border-slate-800 flex flex-col">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Tren Pendapatan Tunai
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Grafik penerimaan kas harian dan volume transaksi pada periode terpilih
                        </p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-600 dark:text-slate-400">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-blue-600 dark:bg-blue-400"></span>
                            Pendapatan (Rp)
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                            Jumlah Transaksi
                        </span>
                    </div>
                </div>
                <div class="relative flex-1 min-h-[260px]">
                    <canvas id="laporanRevenueChart" aria-label="Grafik tren pendapatan tunai"></canvas>
                </div>
            </section>

            {{-- Vehicle Breakdown Chart & Summary (4 cols) --}}
            <section class="lg:col-span-4 print-card-clean bg-white border border-slate-200 rounded-xl p-5 sm:p-6 dark:bg-slate-900 dark:border-slate-800 flex flex-col">
                <div class="mb-4">
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                        Rincian per Jenis Kendaraan
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Proporsi pendapatan tunai berdasarkan tarif
                    </p>
                </div>

                @if ($totalPendapatan === 0 && $totalTransaksi === 0)
                    <x-empty-state
                        icon="chart"
                        title="Belum ada transaksi"
                        description="Belum ada transaksi selesai pada rentang filter ini."
                        class="py-6"
                    />
                @else
                    <div class="relative h-44 mb-4">
                        <canvas id="laporanBreakdownChart" aria-label="Grafik komposisi pendapatan per jenis kendaraan"></canvas>
                    </div>
                @endif

                <div class="mt-auto divide-y divide-slate-200 dark:divide-slate-800 border-t border-slate-200 dark:border-slate-800">
                    @foreach ($byTariff as $row)
                        @php
                            $rowShare = $totalPendapatan > 0
                                ? (int) round(($row['pendapatan'] / $totalPendapatan) * 100)
                                : 0;
                        @endphp
                        <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    {{ $row['nama_jenis'] }}
                                </p>
                                <p class="font-mono tabular-nums text-slate-500 dark:text-slate-400">
                                    {{ number_format($row['jumlah'], 0, ',', '.') }} trx · {{ $rowShare }}%
                                </p>
                            </div>
                            <div class="text-right font-mono tabular-nums shrink-0">
                                <p class="font-bold text-slate-900 dark:text-slate-100">
                                    Rp {{ number_format($row['pendapatan'], 0, ',', '.') }}
                                </p>
                                @if ($row['denda'] > 0)
                                    <p class="text-[11px] text-amber-700 dark:text-amber-400">
                                        Denda Rp {{ number_format($row['denda'], 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Detailed Cash Transaction Ledger --}}
        <section class="print-card-clean bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                        Buku Kas Transaksi Tunai
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Menampilkan {{ number_format($transactions->total(), 0, ',', '.') }} transaksi keluar terverifikasi
                    </p>
                </div>
                <x-badge variant="success" size="sm">Pembayaran Tunai</x-badge>
            </div>

            @if ($transactions->isEmpty())
                <x-empty-state
                    icon="cash"
                    title="Tidak ada transaksi pada periode ini"
                    description="Ubah rentang tanggal atau reset filter jenis kendaraan dan petugas untuk melihat catatan kas."
                />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                                <th class="px-4 py-3">Kode Tiket</th>
                                <th class="px-3 py-3">Plat Nomor</th>
                                <th class="px-3 py-3">Jenis</th>
                                <th class="px-3 py-3">Masuk / Keluar</th>
                                <th class="px-3 py-3 text-right">Durasi</th>
                                <th class="px-3 py-3 text-right">Biaya Parkir</th>
                                <th class="px-3 py-3 text-right">Denda</th>
                                <th class="px-3 py-3 text-right">Total Tunai</th>
                                <th class="px-3 py-3 text-right">Uang Diterima</th>
                                <th class="px-3 py-3 text-right">Kembalian</th>
                                <th class="px-4 py-3">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-xs">
                            @foreach ($transactions as $trx)
                                @php
                                    $durasiMenit = (int) ($trx->durasi_menit ?? 0);
                                    $durasiJam = (int) ($trx->durasi_jam ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                    <td class="px-4 py-3 whitespace-nowrap font-mono font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $trx->kode_tiket }}
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <x-plate :number="$trx->kendaraan?->plat_nomor ?? '-'" size="sm" />
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        {{ $trx->tarif?->nama_jenis ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap font-mono tabular-nums">
                                        <p class="text-slate-600 dark:text-slate-400">
                                            M: {{ $trx->waktu_masuk?->format('d/m H:i') ?? '-' }}
                                        </p>
                                        <p class="text-slate-900 dark:text-slate-100 font-semibold">
                                            K: {{ $trx->waktu_keluar?->format('d/m H:i') ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono tabular-nums text-slate-700 dark:text-slate-300">
                                        <p class="font-semibold">{{ $durasiJam }} jam</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $durasiMenit }} mnt</p>
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono tabular-nums text-slate-800 dark:text-slate-200">
                                        Rp {{ number_format((int) $trx->biaya_parkir, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono tabular-nums">
                                        @if ((int) $trx->denda_karcis_hilang > 0)
                                            <span class="font-semibold text-amber-700 dark:text-amber-400">
                                                Rp {{ number_format((int) $trx->denda_karcis_hilang, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 dark:text-slate-600">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono font-bold tabular-nums text-slate-900 dark:text-slate-50">
                                        Rp {{ number_format((int) $trx->biaya_total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono tabular-nums text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format((int) ($trx->uang_diterima ?? $trx->biaya_total), 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-mono tabular-nums text-emerald-700 dark:text-emerald-400">
                                        Rp {{ number_format((int) ($trx->kembalian ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        {{ $trx->petugasKeluar?->nama_lengkap ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($transactions->hasPages())
                    <div class="no-print px-5 py-3.5 border-t border-slate-200 dark:border-slate-800">
                        {{ $transactions->withQueryString()->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') {
                return;
            }

            function getPalette() {
                const isDark = document.documentElement.classList.contains('dark');
                return {
                    isDark,
                    text: isDark ? '#94A3B8' : '#475569',
                    grid: isDark ? 'rgba(51, 65, 85, 0.55)' : 'rgba(226, 232, 240, 0.9)',
                    barBg: isDark ? 'rgba(96, 165, 250, 0.85)' : 'rgba(29, 78, 216, 0.85)',
                    barBorder: isDark ? '#60A5FA' : '#1D4ED8',
                    lineColor: isDark ? '#34D399' : '#059669',
                    pointBg: isDark ? '#0F172A' : '#FFFFFF',
                    doughnutColors: isDark
                        ? ['#60A5FA', '#34D399', '#FBBF24']
                        : ['#1D4ED8', '#059669', '#D97706'],
                    doughnutBorder: isDark ? '#0F172A' : '#FFFFFF',
                };
            }

            let palette = getPalette();

            const trendCanvas = document.getElementById('laporanRevenueChart');
            let trendChart = null;
            if (trendCanvas) {
                trendChart = new window.Chart(trendCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Pendapatan Tunai (Rp)',
                                data: @json($chartRevenue),
                                yAxisID: 'yRevenue',
                                backgroundColor: palette.barBg,
                                borderColor: palette.barBorder,
                                borderWidth: 1,
                                borderRadius: 6,
                                maxBarThickness: 36,
                                order: 2,
                            },
                            {
                                type: 'line',
                                label: 'Transaksi',
                                data: @json($chartCount),
                                yAxisID: 'yCount',
                                borderColor: palette.lineColor,
                                backgroundColor: palette.lineColor,
                                pointBackgroundColor: palette.pointBg,
                                pointBorderColor: palette.lineColor,
                                pointBorderWidth: 2,
                                pointRadius: 3.5,
                                borderWidth: 2.5,
                                tension: 0.3,
                                order: 1,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0F172A',
                                borderColor: '#334155',
                                borderWidth: 1,
                                padding: 10,
                                titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 12 },
                                bodyFont: { family: "'JetBrains Mono', monospace", size: 12 },
                                callbacks: {
                                    label: function (ctx) {
                                        if (ctx.datasetIndex === 0) {
                                            return ' Pendapatan: ' + window.formatRupiah(ctx.parsed.y);
                                        }
                                        return ' Transaksi: ' + ctx.parsed.y + ' kendaraan';
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: palette.text,
                                    font: { family: "'JetBrains Mono', monospace", size: 11 },
                                },
                            },
                            yRevenue: {
                                type: 'linear',
                                position: 'left',
                                beginAtZero: true,
                                grid: { color: palette.grid },
                                border: { display: false },
                                ticks: {
                                    color: palette.text,
                                    font: { family: "'JetBrains Mono', monospace", size: 11 },
                                    callback: function (value) {
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                        if (value >= 1000) return 'Rp ' + Math.round(value / 1000) + 'rb';
                                        return 'Rp ' + value;
                                    },
                                },
                            },
                            yCount: {
                                type: 'linear',
                                position: 'right',
                                beginAtZero: true,
                                grid: { drawOnChartArea: false },
                                border: { display: false },
                                ticks: {
                                    color: palette.text,
                                    precision: 0,
                                    font: { family: "'JetBrains Mono', monospace", size: 11 },
                                },
                            },
                        },
                    },
                });
            }

            const breakdownCanvas = document.getElementById('laporanBreakdownChart');
            let breakdownChart = null;
            if (breakdownCanvas) {
                breakdownChart = new window.Chart(breakdownCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: @json($breakdownLabels),
                        datasets: [
                            {
                                data: @json($breakdownRevenue),
                                backgroundColor: palette.doughnutColors,
                                borderColor: palette.doughnutBorder,
                                borderWidth: 2,
                                hoverOffset: 4,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: palette.text,
                                    boxWidth: 10,
                                    boxHeight: 10,
                                    padding: 12,
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' },
                                },
                            },
                            tooltip: {
                                backgroundColor: '#0F172A',
                                borderColor: '#334155',
                                borderWidth: 1,
                                padding: 10,
                                bodyFont: { family: "'JetBrains Mono', monospace", size: 12 },
                                callbacks: {
                                    label: function (ctx) {
                                        return ' ' + ctx.label + ': ' + window.formatRupiah(ctx.parsed);
                                    },
                                },
                            },
                        },
                    },
                });
            }

            window.addEventListener('theme-changed', function () {
                const next = getPalette();

                if (trendChart) {
                    trendChart.data.datasets[0].backgroundColor = next.barBg;
                    trendChart.data.datasets[0].borderColor = next.barBorder;
                    trendChart.data.datasets[1].borderColor = next.lineColor;
                    trendChart.data.datasets[1].backgroundColor = next.lineColor;
                    trendChart.data.datasets[1].pointBackgroundColor = next.pointBg;
                    trendChart.data.datasets[1].pointBorderColor = next.lineColor;
                    trendChart.options.scales.x.ticks.color = next.text;
                    trendChart.options.scales.yRevenue.ticks.color = next.text;
                    trendChart.options.scales.yRevenue.grid.color = next.grid;
                    trendChart.options.scales.yCount.ticks.color = next.text;
                    trendChart.update('none');
                }

                if (breakdownChart) {
                    breakdownChart.data.datasets[0].backgroundColor = next.doughnutColors;
                    breakdownChart.data.datasets[0].borderColor = next.doughnutBorder;
                    breakdownChart.options.plugins.legend.labels.color = next.text;
                    breakdownChart.update('none');
                }
            });
        });
    </script>
@endpush
