<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $tariffs = [
            [
                'kode' => 'motor',
                'nama_jenis' => 'Motor',
                'tarif_per_jam' => 2000,
                'tarif_maksimal_harian' => null,
                'aktif' => true,
            ],
            [
                'kode' => 'mobil',
                'nama_jenis' => 'Mobil',
                'tarif_per_jam' => 5000,
                'tarif_maksimal_harian' => null,
                'aktif' => true,
            ],
            [
                'kode' => 'lainnya',
                'nama_jenis' => 'Lainnya / Box / Truk Ringan',
                'tarif_per_jam' => 10000,
                'tarif_maksimal_harian' => null,
                'aktif' => true,
            ],
        ];

        foreach ($tariffs as $tarif) {
            Tarif::updateOrCreate(
                ['kode' => $tarif['kode']],
                $tarif
            );
        }
    }
}
