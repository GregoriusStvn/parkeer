@extends('layouts.app')

@section('title', 'Ringkasan Operasional')
@section('page_title', 'Ringkasan Operasional')
@section('page_subtitle', 'Pantauan pendapatan tunai, okupansi zona, dan aktivitas gerbang')

@section('header_actions')
    <a
        href="{{ route('laporan.index') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="chart" class="w-4 h-4 text-blue-700 dark:text-blue-400" />
        <span>Laporan Keuangan</span>
    </a>
    <a
        href="{{ route('pengaturan.index') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="settings" class="w-4 h-4" />
        <span>Tarif & Zona</span>
    </a>
    <a
        href="{{ route('user.create') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
    >
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('content')
    @php
        $pendapatanHariIni = (int) ($stats['pendapatan_hari_ini'] ?? 0);
        $pendapatanKemarin = (int) ($stats['pendapatan_kemarin'] ?? 0);
        $transaksiHariIni = (int) ($stats['transaksi_hari_ini'] ?? 0);
        $kendaraanAktif = (int) ($stats['kendaraan_aktif'] ?? 0);
        $totalKapasitas = (int) ($stats['total_kapasitas'] ?? 0);
        $totalTerisi = (int) ($stats['total_terisi'] ?? 0);
        $okupansiPersen = (int) ($stats['okupansi_persen'] ?? 0);
        $totalPetugasAktif = (int) ($stats['total_petugas_aktif'] ?? 0);

        $selisihPendapatan = $pendapatanHariIni - $pendapatanKemarin;
        $persenDelta = $pendapatanKemarin > 0
            ? (int) round(($selisihPendapatan / $pendapatanKemarin) * 100)
            : ($pendapatanHariIni > 0 ? 100 : 0);

        $kategoriBadgeMap = [
            'auth' => ['label' => 'Akses', 'variant' => 'primary'],
            'parkir_masuk' => ['label' => 'Masuk', 'variant' => 'success'],
            'parkir_keluar' => ['label' => 'Keluar', 'variant' => 'warning'],
            'pengaturan' => ['label' => 'Pengaturan', 'variant' => 'neutral'],
            'user' => ['label' => 'Pengguna', 'variant' => 'primary'],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Hairline 4-KPI Strip --}}
        <section aria-label="Indikator Utama Hari Ini" class="bg-white border border-slate-200 rounded-xl dark:bg-slate-900 dark:border-slate-800 overflow-hidden">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-800">
                {{-- KPI 1: Pendapatan Hari Ini --}}
                <div class="p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Pendapatan Hari Ini
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center dark:bg-blue-950/70 dark:text-blue-400">
                            <x-icon name="cash" class="w-4 h-4" />
                        </span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                            Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </p>
                        <div class="mt-2 flex items-center gap-2 text-xs">
                            @if ($pendapatanKemarin === 0 && $pendapatanHariIni === 0)
                                <span class="text-slate-500 dark:text-slate-400">Belum ada transaksi tunai</span>
                            @elseif ($selisihPendapatan > 0)
                                <x-badge variant="success" size="sm">+{{ $persenDelta }}%</x-badge>
                                <span class="text-slate-500 dark:text-slate-400 font-mono tabular-nums">
                                    vs kemarin Rp {{ number_format($pendapatanKemarin, 0, ',', '.') }}
                                </span>
                            @elseif ($selisihPendapatan < 0)
                                <x-badge variant="danger" size="sm">{{ $persenDelta }}%</x-badge>
                                <span class="text-slate-500 dark:text-slate-400 font-mono tabular-nums">
                                    vs kemarin Rp {{ number_format($pendapatanKemarin, 0, ',', '.') }}
                                </span>
                            @else
                                <x-badge variant="neutral" size="sm">0%</x-badge>
                                <span class="text-slate-500 dark:text-slate-400">Stabil dari kemarin</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KPI 2: Okupansi Total --}}
                <div class="p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Okupansi Area
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center dark:bg-emerald-950/70 dark:text-emerald-400">
                            <x-icon name="car" class="w-4 h-4" />
                        </span>
                    </div>
                    <div>
                        <div class="flex items-baseline gap-2">
                            <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                                {{ $okupansiPersen }}%
                            </p>
                            <span class="text-xs font-mono tabular-nums text-slate-500 dark:text-slate-400">
                                {{ number_format($totalTerisi, 0, ',', '.') }} / {{ number_format($totalKapasitas, 0, ',', '.') }} slot
                            </span>
                        </div>
                        <div class="mt-2.5 w-full h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all duration-300 {{ $okupansiPersen >= 90 ? 'bg-rose-600 dark:bg-rose-500' : ($okupansiPersen >= 70 ? 'bg-amber-500' : 'bg-emerald-600 dark:bg-emerald-500') }}"
                                style="width: {{ min(100, max(0, $okupansiPersen)) }}%"
                            ></div>
                        </div>
                    </div>
                </div>

                {{-- KPI 3: Kendaraan Aktif & Selesai --}}
                <div class="p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Kendaraan Terparkir
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center dark:bg-amber-950/70 dark:text-amber-400">
                            <x-icon name="ticket" class="w-4 h-4" />
                        </span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                            {{ number_format($kendaraanAktif, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-mono tabular-nums font-semibold text-slate-700 dark:text-slate-300">{{ number_format($transaksiHariIni, 0, ',', '.') }}</span> transaksi keluar hari ini
                        </p>
                    </div>
                </div>

                {{-- KPI 4: Petugas Aktif --}}
                <div class="p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Petugas Aktif
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center dark:bg-slate-800 dark:text-slate-300">
                            <x-icon name="users" class="w-4 h-4" />
                        </span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold tracking-tight font-mono tabular-nums text-slate-900 dark:text-slate-50">
                            {{ number_format($totalPetugasAktif, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Akun petugas berstatus aktif
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Asymmetric Swiss Ops Row: 7-Day Trend Chart + Zone Occupancy --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Chart Card (8 cols) --}}
            <section class="lg:col-span-8 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 dark:bg-slate-900 dark:border-slate-800 flex flex-col">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Tren Pendapatan & Volume 7 Hari
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Total penerimaan tunai harian dibandingkan jumlah kendaraan keluar
                        </p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-600 dark:text-slate-400">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-blue-600 dark:bg-blue-400"></span>
                            Pendapatan (Rp)
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                            Volume Kendaraan
                        </span>
                    </div>
                </div>
                <div class="relative flex-1 min-h-[280px]">
                    <canvas id="adminTrendChart" aria-label="Grafik tren pendapatan dan volume 7 hari"></canvas>
                </div>
            </section>

            {{-- Zone Occupancy Card (4 cols) --}}
            <section class="lg:col-span-4 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 dark:bg-slate-900 dark:border-slate-800 flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Kapasitas Zona
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Ketersediaan slot aktif saat ini
                        </p>
                    </div>
                    <a
                        href="{{ route('pengaturan.index') }}"
                        class="text-xs font-semibold text-blue-700 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        Ubah
                    </a>
                </div>

                @if ($areas->isEmpty())
                    <x-empty-state
                        icon="car"
                        title="Belum ada zona parkir"
                        description="Tambahkan area parkir melalui menu pengaturan."
                        class="py-8"
                    />
                @else
                    <div class="space-y-4 flex-1">
                        @foreach ($areas as $area)
                            @php
                                $pct = (int) $area->okupansi_persen;
                                $barClass = $pct >= 90
                                    ? 'bg-rose-600 dark:bg-rose-500'
                                    : ($pct >= 70 ? 'bg-amber-500' : 'bg-emerald-600 dark:bg-emerald-500');
                                $vehicleIcon = match ($area->tarif?->kode) {
                                    'motor' => 'motorcycle',
                                    'lainnya' => 'truck',
                                    default => 'car',
                                };
                            @endphp
                            <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/70 dark:border-slate-800 dark:bg-slate-950/50">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 flex items-center justify-center shrink-0 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-300">
                                            <x-icon :name="$vehicleIcon" class="w-4 h-4" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">
                                                {{ $area->nama_area }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono tabular-nums">
                                                {{ $area->kode_area }} · Rp {{ number_format((int) ($area->tarif?->tarif_per_jam ?? 0), 0, ',', '.') }}/jam
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-mono font-bold tabular-nums text-slate-800 dark:text-slate-200 shrink-0">
                                        {{ $pct }}%
                                    </span>
                                </div>

                                <div class="mt-3 w-full h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full rounded-full {{ $barClass }}" style="width: {{ min(100, max(0, $pct)) }}%"></div>
                                </div>

                                <div class="mt-2 flex items-center justify-between text-xs font-mono tabular-nums">
                                    <span class="text-slate-600 dark:text-slate-400">
                                        Terisi {{ number_format((int) $area->terisi, 0, ',', '.') }} / {{ number_format((int) $area->kapasitas, 0, ',', '.') }}
                                    </span>
                                    <span class="font-semibold {{ $area->tersedia === 0 ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                                        {{ number_format((int) $area->tersedia, 0, ',', '.') }} tersedia
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- Second Row: Active Vehicles + Recent Activity Timeline --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Active Vehicles (7 cols) --}}
            <section class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Kendaraan Sedang Parkir
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Daftar kendaraan dengan status masuk aktif di area
                        </p>
                    </div>
                    <x-badge variant="primary" size="sm" :dot="true">
                        <span class="font-mono tabular-nums">{{ number_format($kendaraanAktif, 0, ',', '.') }}</span> aktif
                    </x-badge>
                </div>

                @if ($activeVehicles->isEmpty())
                    <x-empty-state
                        icon="car"
                        title="Area parkir sedang kosong"
                        description="Belum ada kendaraan dengan tiket masuk aktif saat ini."
                    />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                                    <th class="px-5 py-3">Plat Nomor</th>
                                    <th class="px-4 py-3">Tiket & Zona</th>
                                    <th class="px-4 py-3">Waktu Masuk</th>
                                    <th class="px-5 py-3 text-right">Tarif/Jam</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                                @foreach ($activeVehicles as $trx)
                                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <x-plate :number="$trx->kendaraan?->plat_nomor ?? '-'" size="sm" />
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <p class="font-mono text-xs font-semibold text-slate-800 dark:text-slate-200">
                                                {{ $trx->kode_tiket }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $trx->tarif?->nama_jenis ?? '-' }} · {{ $trx->area?->nama_area ?? '-' }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <p class="font-mono text-xs tabular-nums text-slate-800 dark:text-slate-200">
                                                {{ $trx->waktu_masuk?->format('d/m/Y H:i') ?? '-' }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                {{ $trx->waktu_masuk?->diffForHumans() ?? '' }}
                                            </p>
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap font-mono text-xs font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                            Rp {{ number_format((int) $trx->tarif_per_jam_snapshot, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- Recent Activity Timeline (5 cols) --}}
            <section class="lg:col-span-5 bg-white border border-slate-200 rounded-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800 flex flex-col">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-50">
                            Aktivitas Terbaru
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Jejak audit operasional sistem terkini
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.monitoring') }}"
                        class="text-xs font-semibold text-blue-700 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        Lihat semua
                    </a>
                </div>

                @if ($recentLogs->isEmpty())
                    <x-empty-state
                        icon="activity"
                        title="Belum ada log aktivitas"
                        description="Aktivitas pengguna dan transaksi akan tercatat otomatis di sini."
                    />
                @else
                    <div class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($recentLogs as $log)
                            @php
                                $badge = $kategoriBadgeMap[$log->kategori] ?? ['label' => ucfirst((string) $log->kategori), 'variant' => 'neutral'];
                            @endphp
                            <div class="px-5 py-3.5 flex items-start gap-3">
                                <div class="pt-0.5 shrink-0">
                                    <x-badge :variant="$badge['variant']" size="sm">{{ $badge['label'] }}</x-badge>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm text-slate-800 dark:text-slate-100 leading-snug">
                                        {{ $log->aktivitas }}
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-500 dark:text-slate-400">
                                        <span class="font-medium text-slate-700 dark:text-slate-300">
                                            {{ $log->user?->nama_lengkap ?? 'Sistem' }}
                                        </span>
                                        <span>·</span>
                                        <span class="font-mono tabular-nums">
                                            {{ $log->waktu_aktivitas?->format('d/m H:i') ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('adminTrendChart');
            if (!canvas || typeof window.Chart === 'undefined') {
                return;
            }

            const labels = @json($chartLabels);
            const revenueData = @json($chartRevenue);
            const volumeData = @json($chartVolume);

            function buildPalette() {
                const isDark = document.documentElement.classList.contains('dark');
                return {
                    isDark,
                    text: isDark ? '#94A3B8' : '#475569',
                    grid: isDark ? 'rgba(51, 65, 85, 0.55)' : 'rgba(226, 232, 240, 0.9)',
                    barBg: isDark ? 'rgba(96, 165, 250, 0.85)' : 'rgba(29, 78, 216, 0.85)',
                    barBorder: isDark ? '#60A5FA' : '#1D4ED8',
                    lineColor: isDark ? '#34D399' : '#059669',
                    pointBg: isDark ? '#0F172A' : '#FFFFFF',
                    tooltipBg: isDark ? '#0F172A' : '#0F172A',
                    tooltipBorder: isDark ? '#334155' : '#1E293B',
                };
            }

            let palette = buildPalette();

            const chart = new window.Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Pendapatan Tunai (Rp)',
                            data: revenueData,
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
                            label: 'Kendaraan Keluar',
                            data: volumeData,
                            yAxisID: 'yVolume',
                            borderColor: palette.lineColor,
                            backgroundColor: palette.lineColor,
                            pointBackgroundColor: palette.pointBg,
                            pointBorderColor: palette.lineColor,
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 5,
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
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: palette.tooltipBg,
                            borderColor: palette.tooltipBorder,
                            borderWidth: 1,
                            padding: 10,
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 12 },
                            bodyFont: { family: "'JetBrains Mono', monospace", size: 12 },
                            callbacks: {
                                label: function (ctx) {
                                    if (ctx.datasetIndex === 0) {
                                        return ' Pendapatan: ' + window.formatRupiah(ctx.parsed.y);
                                    }
                                    return ' Volume: ' + ctx.parsed.y + ' kendaraan';
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                            },
                            ticks: {
                                color: palette.text,
                                font: { family: "'JetBrains Mono', monospace", size: 11 },
                            },
                        },
                        yRevenue: {
                            type: 'linear',
                            position: 'left',
                            beginAtZero: true,
                            grid: {
                                color: palette.grid,
                            },
                            border: {
                                display: false,
                            },
                            ticks: {
                                color: palette.text,
                                font: { family: "'JetBrains Mono', monospace", size: 11 },
                                callback: function (value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                    }
                                    if (value >= 1000) {
                                        return 'Rp ' + Math.round(value / 1000) + 'rb';
                                    }
                                    return 'Rp ' + value;
                                },
                            },
                        },
                        yVolume: {
                            type: 'linear',
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false,
                            },
                            border: {
                                display: false,
                            },
                            ticks: {
                                color: palette.text,
                                precision: 0,
                                font: { family: "'JetBrains Mono', monospace", size: 11 },
                            },
                        },
                    },
                },
            });

            window.addEventListener('theme-changed', function () {
                const next = buildPalette();
                chart.data.datasets[0].backgroundColor = next.barBg;
                chart.data.datasets[0].borderColor = next.barBorder;
                chart.data.datasets[1].borderColor = next.lineColor;
                chart.data.datasets[1].backgroundColor = next.lineColor;
                chart.data.datasets[1].pointBackgroundColor = next.pointBg;
                chart.data.datasets[1].pointBorderColor = next.lineColor;
                chart.options.scales.x.ticks.color = next.text;
                chart.options.scales.yRevenue.ticks.color = next.text;
                chart.options.scales.yRevenue.grid.color = next.grid;
                chart.options.scales.yVolume.ticks.color = next.text;
                chart.update('none');
            });
        });
    </script>
@endpush
