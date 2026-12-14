<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'vehicles';

    protected $primaryKey = 'id';

    protected $fillable = [
        'plat_nomor',
        'tariff_id',
        'catatan',
    ];

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tariff_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'vehicle_id');
    }
}
