<?php

namespace App\Http\Controllers;

use App\Models\ParkingSetting;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$baseQuery, $filters, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $allMatching = (clone $baseQuery)
            ->with('tarif')
            ->get(['id', 'tariff_id', 'waktu_keluar', 'durasi_menit', 'biaya_parkir', 'denda_karcis_hilang', 'biaya_total']);

        $summary = [
            'total_pendapatan' => (int) $allMatching->sum('biaya_total'),
            'total_transaksi' => (int) $allMatching->count(),
            'total_denda' => (int) $allMatching->sum('denda_karcis_hilang'),
            'rata_rata_durasi' => $allMatching->isNotEmpty()
                ? (int) round((float) $allMatching->avg('durasi_menit'))
                : 0,
            'total_kendaraan_aktif' => (int) Transaksi::where('status', 'masuk')->count(),
        ];

        $tariffs = Tarif::orderBy('id')->get();
        $groupedByTariff = $allMatching->groupBy('tariff_id');

        $byTariff = $tariffs->map(function (Tarif $tarif) use ($groupedByTariff): array {
            $items = $groupedByTariff->get($tarif->id, collect());

            return [
                'tariff_id' => $tarif->id,
                'kode' => $tarif->kode,
                'nama_jenis' => $tarif->nama_jenis,
                'jumlah' => (int) $items->count(),
                'pendapatan' => (int) $items->sum('biaya_total'),
                'biaya_parkir' => (int) $items->sum('biaya_parkir'),
                'denda' => (int) $items->sum('denda_karcis_hilang'),
            ];
        })->values();

        [$chartLabels, $chartRevenue, $chartCount] = $this->buildChartSeries($allMatching, $startDate, $endDate);

        $transactions = (clone $baseQuery)
            ->with(['kendaraan', 'tarif', 'area', 'petugasMasuk', 'petugasKeluar'])
            ->orderByDesc('waktu_keluar')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $petugasList = User::whereIn('role', ['petugas', 'admin'])
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'username', 'role']);

        $setting = ParkingSetting::current();

        return view('laporan.index', compact(
            'summary',
            'byTariff',
            'chartLabels',
            'chartRevenue',
            'chartCount',
            'transactions',
            'tariffs',
            'petugasList',
            'filters',
            'setting'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        [$baseQuery, $filters] = $this->buildFilteredQuery($request);

        $filename = sprintf(
            'laporan-parkeer-%s-sd-%s.csv',
            $filters['tanggal_mulai'],
            $filters['tanggal_selesai']
        );

        return response()->streamDownload(function () use ($baseQuery) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar Microsoft Excel membaca karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Tiket',
                'Plat Nomor',
                'Jenis Kendaraan',
                'Area Parkir',
                'Waktu Masuk',
                'Waktu Keluar',
                'Durasi (Menit)',
                'Durasi (Jam)',
                'Tarif/Jam (Rp)',
                'Biaya Parkir (Rp)',
                'Karcis Hilang',
                'Denda Karcis Hilang (Rp)',
                'Total Tunai (Rp)',
                'Uang Diterima (Rp)',
                'Kembalian (Rp)',
                'Metode Pembayaran',
                'Petugas Masuk',
                'Petugas Keluar',
            ]);

            (clone $baseQuery)
                ->with(['kendaraan', 'tarif', 'area', 'petugasMasuk', 'petugasKeluar'])
                ->orderByDesc('waktu_keluar')
                ->orderByDesc('id')
                ->chunk(200, function (Collection $rows) use ($handle) {
                    foreach ($rows as $t) {
                        fputcsv($handle, [
                            $t->kode_tiket,
                            $t->kendaraan?->plat_nomor ?? '-',
                            $t->tarif?->nama_jenis ?? '-',
                            $t->area?->nama_area ?? '-',
                            $t->waktu_masuk?->format('Y-m-d H:i:s') ?? '-',
                            $t->waktu_keluar?->format('Y-m-d H:i:s') ?? '-',
                            (int) ($t->durasi_menit ?? 0),
                            (int) ($t->durasi_jam ?? 0),
                            (int) $t->tarif_per_jam_snapshot,
                            (int) $t->biaya_parkir,
                            $t->karcis_hilang ? 'Ya' : 'Tidak',
                            (int) $t->denda_karcis_hilang,
                            (int) $t->biaya_total,
                            (int) ($t->uang_diterima ?? $t->biaya_total),
                            (int) ($t->kembalian ?? 0),
                            strtoupper((string) $t->metode_pembayaran),
                            $t->petugasMasuk?->nama_lengkap ?? '-',
                            $t->petugasKeluar?->nama_lengkap ?? '-',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Builder<Transaksi>, 1: array<string, mixed>, 2: Carbon, 3: Carbon}
     */
    private function buildFilteredQuery(Request $request): array
    {
        $periode = (string) $request->query('periode', '7_hari');
        if (!in_array($periode, ['hari_ini', '7_hari', '30_hari', 'custom'], true)) {
            $periode = '7_hari';
        }

        $today = now()->copy();

        if ($periode === 'hari_ini') {
            $startDate = $today->copy()->startOfDay();
            $endDate = $today->copy()->endOfDay();
        } elseif ($periode === '30_hari') {
            $startDate = $today->copy()->subDays(29)->startOfDay();
            $endDate = $today->copy()->endOfDay();
        } elseif ($periode === 'custom') {
            $rawMulai = $request->query('tanggal_mulai');
            $rawSelesai = $request->query('tanggal_selesai');

            try {
                $startDate = $rawMulai ? Carbon::parse((string) $rawMulai)->startOfDay() : $today->copy()->subDays(6)->startOfDay();
            } catch (\Throwable) {
                $startDate = $today->copy()->subDays(6)->startOfDay();
            }

            try {
                $endDate = $rawSelesai ? Carbon::parse((string) $rawSelesai)->endOfDay() : $today->copy()->endOfDay();
            } catch (\Throwable) {
                $endDate = $today->copy()->endOfDay();
            }

            if ($startDate->greaterThan($endDate)) {
                [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
            }
        } else {
            $startDate = $today->copy()->subDays(6)->startOfDay();
            $endDate = $today->copy()->endOfDay();
        }

        $tariffId = $request->filled('tariff_id') ? (int) $request->query('tariff_id') : null;
        $petugasId = $request->filled('petugas_id') ? (int) $request->query('petugas_id') : null;

        $query = Transaksi::query()
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$startDate, $endDate]);

        if ($tariffId) {
            $query->where('tariff_id', $tariffId);
        }

        if ($petugasId) {
            $query->where('petugas_keluar_id', $petugasId);
        }

        $filters = [
            'periode' => $periode,
            'tanggal_mulai' => $startDate->format('Y-m-d'),
            'tanggal_selesai' => $endDate->format('Y-m-d'),
            'tariff_id' => $tariffId,
            'petugas_id' => $petugasId,
        ];

        return [$query, $filters, $startDate, $endDate];
    }

    /**
     * @return array{0: array<int, string>, 1: array<int, int>, 2: array<int, int>}
     */
    private function buildChartSeries(Collection $transactions, Carbon $startDate, Carbon $endDate): array
    {
        $grouped = $transactions->groupBy(
            fn (Transaksi $t) => $t->waktu_keluar?->format('Y-m-d')
        );

        $periodStart = $startDate->copy()->startOfDay();
        $periodEnd = $endDate->copy()->startOfDay();

        // Batasi agar rentang custom ekstrem tidak membebani chart
        if ($periodStart->diffInDays($periodEnd) > 90) {
            $periodStart = $periodEnd->copy()->subDays(90);
        }

        $labels = [];
        $revenues = [];
        $counts = [];

        foreach (CarbonPeriod::create($periodStart, $periodEnd) as $day) {
            $key = $day->format('Y-m-d');
            $bucket = $grouped->get($key, collect());

            $labels[] = $day->translatedFormat('d M');
            $revenues[] = (int) $bucket->sum('biaya_total');
            $counts[] = (int) $bucket->count();
        }

        return [$labels, $revenues, $counts];
    }
}
