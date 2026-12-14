<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AreaParkir extends Model
{
    protected $table = 'parking_areas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'tariff_id',
        'kode_area',
        'nama_area',
        'kapasitas',
        'terisi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'terisi' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function getTersediaAttribute(): int
    {
        return max(0, (int) $this->kapasitas - (int) $this->terisi);
    }

    public function getOkupansiPersenAttribute(): int
    {
        return $this->kapasitas > 0
            ? (int) round(($this->terisi / $this->kapasitas) * 100)
            : 0;
    }

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tariff_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'parking_area_id');
    }
}
