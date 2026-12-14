<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSetting extends Model
{
    protected $table = 'parking_settings';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_lokasi',
        'alamat_lokasi',
        'telepon_lokasi',
        'denda_karcis_hilang',
        'grace_period_menit',
        'catatan_karcis',
    ];

    protected function casts(): array
    {
        return [
            'denda_karcis_hilang' => 'integer',
            'grace_period_menit' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::first() ?? new static([
            'nama_lokasi' => 'PARKEER Central',
            'alamat_lokasi' => 'Jl. Babakan Sari No. 45, Bandung',
            'telepon_lokasi' => '(022) 720-4510',
            'denda_karcis_hilang' => 20000,
            'grace_period_menit' => 10,
            'catatan_karcis' => 'Simpan karcis ini dengan baik. Denda karcis hilang berlaku sesuai ketentuan pengelola.',
        ]);
    }
}
