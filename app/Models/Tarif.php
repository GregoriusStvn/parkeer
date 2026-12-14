<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarif extends Model
{
    protected $table = 'tariffs';

    protected $primaryKey = 'id';

    protected $fillable = [
        'kode',
        'nama_jenis',
        'tarif_per_jam',
        'tarif_maksimal_harian',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'tarif_per_jam' => 'integer',
            'tarif_maksimal_harian' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function areas(): HasMany
    {
        return $this->hasMany(AreaParkir::class, 'tariff_id');
    }

    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'tariff_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'tariff_id');
    }
}
