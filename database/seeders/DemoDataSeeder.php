<?php

namespace Database\Seeders;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\ParkingSetting;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Transaksi::count() > 0) {
            return;
        }

        DB::transaction(function () {
            $admin = User::where('username', 'admin_steven')->firstOrFail();
            $petugas = User::where('username', 'petugas_agung')->firstOrFail();
            $setting = ParkingSetting::current();

            $tarifMotor = Tarif::where('kode', 'motor')->firstOrFail();
            $tarifMobil = Tarif::where('kode', 'mobil')->firstOrFail();
            $tarifLainnya = Tarif::where('kode', 'lainnya')->firstOrFail();

            $areaMotor = AreaParkir::where('kode_area', 'A-MTR')->firstOrFail();
            $areaMobil = AreaParkir::where('kode_area', 'B-MBL')->firstOrFail();
            $areaLainnya = AreaParkir::where('kode_area', 'C-LNY')->firstOrFail();

            $tarifMap = [
                'motor' => ['tarif' => $tarifMotor, 'area' => $areaMotor],
                'mobil' => ['tarif' => $tarifMobil, 'area' => $areaMobil],
                'lainnya' => ['tarif' => $tarifLainnya, 'area' => $areaLainnya],
            ];

            // 18 transaksi tunai selesai dalam 7 hari terakhir
            $completedSpecs = [
                ['plat' => 'D 4821 AJK', 'jenis' => 'motor',   'days_ago' => 6, 'durasi_menit' => 115, 'hilang' => false, 'uang' => 5000],
                ['plat' => 'B 1942 KLO', 'jenis' => 'mobil',   'days_ago' => 6, 'durasi_menit' => 170, 'hilang' => false, 'uang' => 20000],
                ['plat' => 'D 6712 VBC', 'jenis' => 'motor',   'days_ago' => 5, 'durasi_menit' => 45,  'hilang' => false, 'uang' => 5000],
                ['plat' => 'F 3108 RTY', 'jenis' => 'mobil',   'days_ago' => 5, 'durasi_menit' => 230, 'hilang' => false, 'uang' => 20000],
                ['plat' => 'D 2205 MNP', 'jenis' => 'lainnya', 'days_ago' => 4, 'durasi_menit' => 130, 'hilang' => false, 'uang' => 50000],
                ['plat' => 'B 8473 WXY', 'jenis' => 'mobil',   'days_ago' => 4, 'durasi_menit' => 95,  'hilang' => false, 'uang' => 10000],
                ['plat' => 'D 5129 QWE', 'jenis' => 'motor',   'days_ago' => 3, 'durasi_menit' => 190, 'hilang' => false, 'uang' => 10000],
                ['plat' => 'Z 7041 HJK', 'jenis' => 'mobil',   'days_ago' => 3, 'durasi_menit' => 125, 'hilang' => true,  'uang' => 50000],
                ['plat' => 'D 3810 ASD', 'jenis' => 'motor',   'days_ago' => 2, 'durasi_menit' => 70,  'hilang' => false, 'uang' => 5000],
                ['plat' => 'B 4490 LKJ', 'jenis' => 'mobil',   'days_ago' => 2, 'durasi_menit' => 260, 'hilang' => false, 'uang' => 50000],
                ['plat' => 'D 9123 ZXC', 'jenis' => 'lainnya', 'days_ago' => 2, 'durasi_menit' => 80,  'hilang' => false, 'uang' => 20000],
                ['plat' => 'E 6012 BNM', 'jenis' => 'motor',   'days_ago' => 1, 'durasi_menit' => 145, 'hilang' => false, 'uang' => 10000],
                ['plat' => 'D 1184 FGH', 'jenis' => 'mobil',   'days_ago' => 1, 'durasi_menit' => 185, 'hilang' => false, 'uang' => 20000],
                ['plat' => 'B 2765 UIO', 'jenis' => 'motor',   'days_ago' => 1, 'durasi_menit' => 55,  'hilang' => true,  'uang' => 50000],
                ['plat' => 'D 7349 JKL', 'jenis' => 'mobil',   'days_ago' => 1, 'durasi_menit' => 110, 'hilang' => false, 'uang' => 10000],
                ['plat' => 'T 8820 VBN', 'jenis' => 'motor',   'days_ago' => 0, 'durasi_menit' => 85,  'hilang' => false, 'uang' => 5000],
                ['plat' => 'D 5501 KLM', 'jenis' => 'mobil',   'days_ago' => 0, 'durasi_menit' => 135, 'hilang' => false, 'uang' => 20000],
                ['plat' => 'B 3392 OPQ', 'jenis' => 'lainnya', 'days_ago' => 0, 'durasi_menit' => 65,  'hilang' => false, 'uang' => 20000],
            ];

            $dailySequence = [];
            $todayStart = now()->copy()->startOfDay();

            foreach ($completedSpecs as $index => $spec) {
                $pair = $tarifMap[$spec['jenis']];
                $tarif = $pair['tarif'];
                $area = $pair['area'];

                $kendaraan = Kendaraan::firstOrCreate(
                    ['plat_nomor' => $spec['plat']],
                    ['tariff_id' => $tarif->id]
                );

                if ($spec['days_ago'] === 0) {
                    $keluar = now()->copy()->subMinutes(8 + ($index % 3) * 12);
                    if ($keluar->lt($todayStart)) {
                        $keluar = $todayStart->copy()->addMinutes(2 + ($index % 3));
                    }
                    $masuk = $keluar->copy()->subMinutes($spec['durasi_menit']);
                } else {
                    $keluar = now()->copy()->subDays($spec['days_ago'])->setTime(11 + ($index % 7), 15 + ($index % 4) * 10, 0);
                    $masuk = $keluar->copy()->subMinutes($spec['durasi_menit']);
                }

                $dateKey = $masuk->format('ymd');
                $dailySequence[$dateKey] = ($dailySequence[$dateKey] ?? 0) + 1;
                $kodeTiket = sprintf('PKR-%s-%04d', $dateKey, $dailySequence[$dateKey]);

                $durasiJam = max(1, (int) ceil($spec['durasi_menit'] / 60));
                $biayaParkir = $durasiJam * $tarif->tarif_per_jam;
                $denda = $spec['hilang'] ? (int) $setting->denda_karcis_hilang : 0;
                $biayaTotal = $biayaParkir + $denda;
                $uangDiterima = max($spec['uang'], $biayaTotal);
                $kembalian = $uangDiterima - $biayaTotal;

                Transaksi::create([
                    'kode_tiket' => $kodeTiket,
                    'vehicle_id' => $kendaraan->id,
                    'tariff_id' => $tarif->id,
                    'parking_area_id' => $area->id,
                    'petugas_masuk_id' => $petugas->id,
                    'petugas_keluar_id' => $petugas->id,
                    'waktu_masuk' => $masuk,
                    'waktu_keluar' => $keluar,
                    'tarif_per_jam_snapshot' => $tarif->tarif_per_jam,
                    'durasi_menit' => $spec['durasi_menit'],
                    'durasi_jam' => $durasiJam,
                    'biaya_parkir' => $biayaParkir,
                    'denda_karcis_hilang' => $denda,
                    'karcis_hilang' => $spec['hilang'],
                    'biaya_total' => $biayaTotal,
                    'metode_pembayaran' => 'tunai',
                    'uang_diterima' => $uangDiterima,
                    'kembalian' => $kembalian,
                    'status' => 'keluar',
                    'catatan' => $spec['hilang'] ? 'Karcis hilang, verifikasi STNK selesai' : null,
                ]);

                if ($spec['days_ago'] <= 1) {
                    LogAktivitas::create([
                        'user_id' => $petugas->id,
                        'kategori' => 'parkir_keluar',
                        'aktivitas' => sprintf(
                            'Pembayaran tunai %s (%s) — Rp %s',
                            $spec['plat'],
                            $kodeTiket,
                            number_format($biayaTotal, 0, ',', '.')
                        ),
                        'meta' => [
                            'kode_tiket' => $kodeTiket,
                            'plat_nomor' => $spec['plat'],
                            'biaya_total' => $biayaTotal,
                            'metode' => 'tunai',
                        ],
                        'ip_address' => '127.0.0.1',
                        'waktu_aktivitas' => $keluar,
                    ]);
                }
            }

            // 6 kendaraan yang sedang terparkir saat ini
            $activeSpecs = [
                ['plat' => 'D 4190 XYZ', 'jenis' => 'motor',   'minutes_ago' => 35],
                ['plat' => 'B 7712 RST', 'jenis' => 'mobil',   'minutes_ago' => 75],
                ['plat' => 'D 6024 GHI', 'jenis' => 'motor',   'minutes_ago' => 110],
                ['plat' => 'F 2189 DEF', 'jenis' => 'mobil',   'minutes_ago' => 48],
                ['plat' => 'D 9931 UVW', 'jenis' => 'motor',   'minutes_ago' => 18],
                ['plat' => 'B 1456 CDE', 'jenis' => 'lainnya', 'minutes_ago' => 62],
            ];

            $areaCounts = [
                $areaMotor->id => 0,
                $areaMobil->id => 0,
                $areaLainnya->id => 0,
            ];

            foreach ($activeSpecs as $spec) {
                $pair = $tarifMap[$spec['jenis']];
                $tarif = $pair['tarif'];
                $area = $pair['area'];

                $kendaraan = Kendaraan::firstOrCreate(
                    ['plat_nomor' => $spec['plat']],
                    ['tariff_id' => $tarif->id]
                );

                $masuk = now()->copy()->subMinutes($spec['minutes_ago']);
                $dateKey = $masuk->format('ymd');
                $dailySequence[$dateKey] = ($dailySequence[$dateKey] ?? 0) + 1;
                $kodeTiket = sprintf('PKR-%s-%04d', $dateKey, $dailySequence[$dateKey]);

                Transaksi::create([
                    'kode_tiket' => $kodeTiket,
                    'vehicle_id' => $kendaraan->id,
                    'tariff_id' => $tarif->id,
                    'parking_area_id' => $area->id,
                    'petugas_masuk_id' => $petugas->id,
                    'waktu_masuk' => $masuk,
                    'tarif_per_jam_snapshot' => $tarif->tarif_per_jam,
                    'metode_pembayaran' => 'tunai',
                    'status' => 'masuk',
                ]);

                $areaCounts[$area->id]++;

                LogAktivitas::create([
                    'user_id' => $petugas->id,
                    'kategori' => 'parkir_masuk',
                    'aktivitas' => sprintf('Kendaraan masuk %s di %s (%s)', $spec['plat'], $area->nama_area, $kodeTiket),
                    'meta' => [
                        'kode_tiket' => $kodeTiket,
                        'plat_nomor' => $spec['plat'],
                        'area' => $area->kode_area,
                    ],
                    'ip_address' => '127.0.0.1',
                    'waktu_aktivitas' => $masuk,
                ]);
            }

            foreach ($areaCounts as $areaId => $count) {
                AreaParkir::where('id', $areaId)->update(['terisi' => $count]);
            }

            LogAktivitas::create([
                'user_id' => $admin->id,
                'kategori' => 'pengaturan',
                'aktivitas' => 'Inisialisasi tarif, kapasitas zona, dan pengaturan lokasi PARKEER Central',
                'meta' => ['lokasi' => $setting->nama_lokasi],
                'ip_address' => '127.0.0.1',
                'waktu_aktivitas' => now()->copy()->subDays(6)->setTime(8, 0, 0),
            ]);

            LogAktivitas::create([
                'user_id' => $petugas->id,
                'kategori' => 'auth',
                'aktivitas' => 'Petugas Agung Setyo memulai shift operasional',
                'meta' => ['username' => $petugas->username],
                'ip_address' => '127.0.0.1',
                'waktu_aktivitas' => now()->copy()->subHours(2),
            ]);
        });
    }
}
