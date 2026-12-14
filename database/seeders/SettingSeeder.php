<?php

namespace Database\Seeders;

use App\Models\ParkingSetting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        if (ParkingSetting::query()->exists()) {
            return;
        }

        ParkingSetting::firstOrCreate(
            ['nama_lokasi' => 'PARKEER Central'],
            [
                'alamat_lokasi' => 'Jl. Babakan Sari No. 45, Bandung',
                'telepon_lokasi' => '(022) 720-4510',
                'denda_karcis_hilang' => 20000,
                'grace_period_menit' => 10,
                'catatan_karcis' => 'Simpan karcis ini dengan baik. Denda karcis hilang Rp 20.000. Pembayaran hanya tunai.',
            ]
        );
    }
}
