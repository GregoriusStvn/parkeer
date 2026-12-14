<?php

namespace App\Services;

use App\Models\ParkingSetting;
use App\Models\Transaksi;
use Carbon\Carbon;

class ParkingFeeService
{
    /**
     * Hitung rincian durasi dan biaya parkir tunai untuk transaksi.
     *
     * @return array{
     *     durasi_menit: int,
     *     durasi_jam: int,
     *     biaya_parkir: int,
     *     denda_karcis_hilang: int,
     *     biaya_total: int
     * }
     */
    public function calculate(
        Transaksi $transaksi,
        Carbon $waktuKeluar,
        bool $karcisHilang = false,
        ?ParkingSetting $setting = null
    ): array {
        $waktuMasuk = $transaksi->waktu_masuk instanceof Carbon
            ? $transaksi->waktu_masuk->copy()
            : Carbon::parse($transaksi->waktu_masuk);

        $durasiMenit = $waktuKeluar->lessThan($waktuMasuk)
            ? 0
            : (int) floor($waktuMasuk->diffInMinutes($waktuKeluar));

        $durasiJam = max(1, (int) ceil($durasiMenit / 60));

        $tarifPerJam = (int) ($transaksi->tarif_per_jam_snapshot ?: ($transaksi->tarif?->tarif_per_jam ?? 0));
        $biayaParkir = $durasiJam * $tarifPerJam;

        $maxHarian = $transaksi->tarif?->tarif_maksimal_harian;
        if ($maxHarian !== null && $maxHarian > 0) {
            $biayaHarianMax = min(24 * $tarifPerJam, (int) $maxHarian);
            $fullDays = intdiv($durasiJam, 24);
            $remainingHours = $durasiJam % 24;
            $biayaParkir = ($fullDays * $biayaHarianMax) + min($remainingHours * $tarifPerJam, (int) $maxHarian);
        }

        $setting = $setting ?? ParkingSetting::current();
        $denda = $karcisHilang ? (int) $setting->denda_karcis_hilang : 0;

        return [
            'durasi_menit' => $durasiMenit,
            'durasi_jam' => $durasiJam,
            'biaya_parkir' => $biayaParkir,
            'denda_karcis_hilang' => $denda,
            'biaya_total' => $biayaParkir + $denda,
        ];
    }
}
