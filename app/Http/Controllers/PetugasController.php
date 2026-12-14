<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\ParkingSetting;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Services\ParkingFeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function __construct(
        private readonly ParkingFeeService $feeService
    ) {
    }

    public function index(): View
    {
        $areas = AreaParkir::with('tarif')
            ->where('aktif', true)
            ->orderBy('kode_area')
            ->get();

        $todayStart = now()->copy()->startOfDay();
        $todayEnd = now()->copy()->endOfDay();

        $shiftStats = [
            'masuk_hari_ini' => (int) Transaksi::whereBetween('waktu_masuk', [$todayStart, $todayEnd])->count(),
            'keluar_hari_ini' => (int) Transaksi::where('status', 'keluar')
                ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
                ->count(),
            'tunai_hari_ini' => (int) Transaksi::where('status', 'keluar')
                ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
                ->sum('biaya_total'),
            'sedang_parkir' => (int) Transaksi::where('status', 'masuk')->count(),
        ];

        $activeVehicles = Transaksi::with(['kendaraan', 'tarif', 'area', 'petugasMasuk'])
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(12)
            ->get();

        return view('petugas.dashboard', compact('areas', 'shiftStats', 'activeVehicles'));
    }

    public function masuk(): View
    {
        $tariffs = Tarif::where('aktif', true)->orderBy('id')->get();
        $areas = AreaParkir::with('tarif')->where('aktif', true)->orderBy('kode_area')->get();
        $recentMasuk = Transaksi::with(['kendaraan', 'tarif', 'area'])
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(8)
            ->get();

        return view('petugas.masuk', compact('tariffs', 'areas', 'recentMasuk'));
    }

    public function storeMasuk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:20'],
            'tariff_id' => ['required', 'integer', 'exists:tariffs,id'],
            'parking_area_id' => ['required', 'integer', 'exists:parking_areas,id'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'plat_nomor.required' => 'Plat nomor kendaraan wajib diisi.',
            'tariff_id.required' => 'Jenis kendaraan wajib dipilih.',
            'parking_area_id.required' => 'Zona parkir wajib dipilih.',
        ]);

        $platNomor = preg_replace('/\s+/', ' ', mb_strtoupper(trim($validated['plat_nomor']))) ?? '';
        if ($platNomor === '') {
            return back()
                ->withInput()
                ->withErrors(['plat_nomor' => 'Plat nomor tidak valid.']);
        }

        $result = DB::transaction(function () use ($validated, $platNomor, $request) {
            $area = AreaParkir::where('id', (int) $validated['parking_area_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$area->aktif) {
                return ['error' => "Area {$area->nama_area} sedang tidak aktif."];
            }

            if ($area->terisi >= $area->kapasitas) {
                return ['error' => "Slot parkir di {$area->nama_area} sudah penuh ({$area->terisi}/{$area->kapasitas})."];
            }

            $tarif = Tarif::findOrFail((int) $validated['tariff_id']);

            $kendaraan = Kendaraan::firstOrCreate(
                ['plat_nomor' => $platNomor],
                ['tariff_id' => $tarif->id]
            );

            $sudahParkir = Transaksi::where('vehicle_id', $kendaraan->id)
                ->where('status', 'masuk')
                ->lockForUpdate()
                ->exists();

            if ($sudahParkir) {
                return ['error' => "Kendaraan {$platNomor} masih tercatat sedang parkir dan belum keluar."];
            }

            if ($kendaraan->tariff_id !== $tarif->id) {
                $kendaraan->update(['tariff_id' => $tarif->id]);
            }

            $prefix = 'PKR-' . now()->format('ymd') . '-';
            $lastTicket = Transaksi::where('kode_tiket', 'LIKE', $prefix . '%')
                ->orderByDesc('kode_tiket')
                ->value('kode_tiket');

            $sequence = $lastTicket ? ((int) substr($lastTicket, -4)) + 1 : 1;
            $kodeTiket = sprintf('%s%04d', $prefix, $sequence);

            while (Transaksi::where('kode_tiket', $kodeTiket)->exists()) {
                $sequence++;
                $kodeTiket = sprintf('%s%04d', $prefix, $sequence);
            }

            $transaksi = Transaksi::create([
                'kode_tiket' => $kodeTiket,
                'vehicle_id' => $kendaraan->id,
                'tariff_id' => $tarif->id,
                'parking_area_id' => $area->id,
                'petugas_masuk_id' => Auth::id(),
                'waktu_masuk' => now(),
                'tarif_per_jam_snapshot' => $tarif->tarif_per_jam,
                'metode_pembayaran' => 'tunai',
                'status' => 'masuk',
                'catatan' => isset($validated['catatan']) && trim((string) $validated['catatan']) !== ''
                    ? trim((string) $validated['catatan'])
                    : null,
            ]);

            $area->increment('terisi');

            LogAktivitas::record(
                Auth::id(),
                'parkir_masuk',
                "Kendaraan masuk {$platNomor} di {$area->nama_area} ({$kodeTiket})",
                [
                    'transaksi_id' => $transaksi->id,
                    'kode_tiket' => $kodeTiket,
                    'plat_nomor' => $platNomor,
                    'area' => $area->kode_area,
                ],
                $request->ip()
            );

            return ['transaksi' => $transaksi];
        });

        if (isset($result['error'])) {
            return back()->withInput()->with('error', $result['error']);
        }

        return redirect()
            ->route('petugas.cetakKarcis', $result['transaksi'])
            ->with('success', "Kendaraan {$platNomor} tercatat masuk ({$result['transaksi']->kode_tiket}).");
    }

    public function cetakKarcis(Transaksi $transaksi): View
    {
        $transaksi->load(['kendaraan', 'tarif', 'area', 'petugasMasuk']);
        $setting = ParkingSetting::current();

        return view('petugas.cetak_karcis', compact('transaksi', 'setting'));
    }

    public function keluar(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $transaksiId = $request->query('transaksi_id');
        $setting = ParkingSetting::current();
        $waktuKeluar = now();
        $transaksi = null;
        $calc = null;

        if ($transaksiId) {
            $transaksi = Transaksi::with(['kendaraan', 'tarif', 'area', 'petugasMasuk'])
                ->where('status', 'masuk')
                ->find((int) $transaksiId);

            if (!$transaksi) {
                session()->now('error', 'Transaksi parkir aktif tidak ditemukan atau kendaraan sudah keluar.');
            }
        } elseif ($cari !== '') {
            $like = '%' . mb_strtolower($cari) . '%';
            $compact = '%' . preg_replace('/\s+/', '', mb_strtolower($cari)) . '%';

            $transaksi = Transaksi::with(['kendaraan', 'tarif', 'area', 'petugasMasuk'])
                ->where('status', 'masuk')
                ->where(function ($query) use ($like, $compact) {
                    $query->whereRaw('LOWER(kode_tiket) LIKE ?', [$like])
                        ->orWhereHas('kendaraan', function ($q) use ($like, $compact) {
                            $q->whereRaw('LOWER(plat_nomor) LIKE ?', [$like])
                                ->orWhereRaw("REPLACE(LOWER(plat_nomor), ' ', '') LIKE ?", [$compact]);
                        });
                })
                ->orderByDesc('waktu_masuk')
                ->first();

            if (!$transaksi) {
                session()->now('error', "Kendaraan atau kode tiket \"{$cari}\" tidak ditemukan.");
            }
        }

        if ($transaksi) {
            $calc = $this->feeService->calculate($transaksi, $waktuKeluar, false, $setting);
        }

        $activeVehicles = Transaksi::with(['kendaraan', 'tarif', 'area'])
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(30)
            ->get();

        return view('petugas.keluar', compact(
            'transaksi',
            'calc',
            'waktuKeluar',
            'cari',
            'setting',
            'activeVehicles'
        ));
    }

    public function storeKeluar(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'uang_diterima' => ['required', 'integer', 'min:0', 'max:100000000'],
            'karcis_hilang' => ['nullable', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'uang_diterima.required' => 'Nominal uang tunai yang diterima wajib diisi.',
            'uang_diterima.integer' => 'Nominal uang tunai harus berupa angka bulat.',
        ]);

        $result = DB::transaction(function () use ($validated, $request, $transaksi) {
            $lockedTx = Transaksi::with(['kendaraan', 'tarif'])
                ->where('id', $transaksi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTx->status === 'keluar') {
                return ['already_done' => true, 'transaksi' => $lockedTx];
            }

            $setting = ParkingSetting::current();
            $waktuKeluar = now();
            $karcisHilang = $request->boolean('karcis_hilang');

            $calc = $this->feeService->calculate($lockedTx, $waktuKeluar, $karcisHilang, $setting);
            $uangDiterima = (int) $validated['uang_diterima'];

            if ($uangDiterima < $calc['biaya_total']) {
                return [
                    'error' => 'Uang tunai diterima (Rp '
                        . number_format($uangDiterima, 0, ',', '.')
                        . ') kurang dari total tagihan (Rp '
                        . number_format($calc['biaya_total'], 0, ',', '.')
                        . ').',
                ];
            }

            $kembalian = $uangDiterima - $calc['biaya_total'];

            $lockedTx->update([
                'petugas_keluar_id' => Auth::id(),
                'waktu_keluar' => $waktuKeluar,
                'durasi_menit' => $calc['durasi_menit'],
                'durasi_jam' => $calc['durasi_jam'],
                'biaya_parkir' => $calc['biaya_parkir'],
                'denda_karcis_hilang' => $calc['denda_karcis_hilang'],
                'karcis_hilang' => $karcisHilang,
                'biaya_total' => $calc['biaya_total'],
                'metode_pembayaran' => 'tunai',
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'status' => 'keluar',
                'catatan' => isset($validated['catatan']) && trim((string) $validated['catatan']) !== ''
                    ? trim((string) $validated['catatan'])
                    : $lockedTx->catatan,
            ]);

            $area = AreaParkir::where('id', $lockedTx->parking_area_id)
                ->lockForUpdate()
                ->first();

            if ($area && $area->terisi > 0) {
                $area->decrement('terisi');
            }

            $plat = $lockedTx->kendaraan?->plat_nomor ?? '-';
            LogAktivitas::record(
                Auth::id(),
                'parkir_keluar',
                sprintf(
                    'Pembayaran tunai %s (%s) — Rp %s',
                    $plat,
                    $lockedTx->kode_tiket,
                    number_format($calc['biaya_total'], 0, ',', '.')
                ),
                [
                    'transaksi_id' => $lockedTx->id,
                    'kode_tiket' => $lockedTx->kode_tiket,
                    'plat_nomor' => $plat,
                    'biaya_total' => $calc['biaya_total'],
                    'uang_diterima' => $uangDiterima,
                    'kembalian' => $kembalian,
                    'karcis_hilang' => $karcisHilang,
                    'metode' => 'tunai',
                ],
                $request->ip()
            );

            return ['transaksi' => $lockedTx];
        });

        if (isset($result['already_done'])) {
            return redirect()
                ->route('petugas.cetakStruk', $result['transaksi'])
                ->with('error', 'Transaksi ini sudah diselesaikan sebelumnya.');
        }

        if (isset($result['error'])) {
            return back()->withInput()->with('error', $result['error']);
        }

        return redirect()
            ->route('petugas.cetakStruk', $result['transaksi'])
            ->with('success', 'Pembayaran tunai berhasil diproses.');
    }

    public function cetakStruk(Transaksi $transaksi): View
    {
        $transaksi->load(['kendaraan', 'tarif', 'area', 'petugasMasuk', 'petugasKeluar']);
        $setting = ParkingSetting::current();

        return view('petugas.cetak_struk', compact('transaksi', 'setting'));
    }
}
