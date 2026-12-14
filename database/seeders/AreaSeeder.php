<?php

namespace Database\Seeders;

use App\Models\AreaParkir;
use App\Models\Tarif;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $motor = Tarif::where('kode', 'motor')->firstOrFail();
        $mobil = Tarif::where('kode', 'mobil')->firstOrFail();
        $lainnya = Tarif::where('kode', 'lainnya')->firstOrFail();

        $areas = [
            [
                'kode_area' => 'A-MTR',
                'tariff_id' => $motor->id,
                'nama_area' => 'Zona A - Motor',
                'kapasitas' => 100,
                'aktif' => true,
            ],
            [
                'kode_area' => 'B-MBL',
                'tariff_id' => $mobil->id,
                'nama_area' => 'Zona B - Mobil',
                'kapasitas' => 50,
                'aktif' => true,
            ],
            [
                'kode_area' => 'C-LNY',
                'tariff_id' => $lainnya->id,
                'nama_area' => 'Zona C - Lainnya',
                'kapasitas' => 10,
                'aktif' => true,
            ],
        ];

        foreach ($areas as $area) {
            AreaParkir::updateOrCreate(
                ['kode_area' => $area['kode_area']],
                $area
            );
        }
    }
}
