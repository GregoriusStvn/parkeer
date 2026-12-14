<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'parking_transactions';

    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_tiket',
        'vehicle_id',
        'tariff_id',
        'parking_area_id',
        'petugas_masuk_id',
        'petugas_keluar_id',
        'waktu_masuk',
        'waktu_keluar',
        'tarif_per_jam_snapshot',
        'durasi_menit',
        'durasi_jam',
        'biaya_parkir',
        'denda_karcis_hilang',
        'karcis_hilang',
        'biaya_total',
        'metode_pembayaran',
        'uang_diterima',
        'kembalian',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_masuk' => 'datetime',
            'waktu_keluar' => 'datetime',
            'tarif_per_jam_snapshot' => 'integer',
            'durasi_menit' => 'integer',
            'durasi_jam' => 'integer',
            'biaya_parkir' => 'integer',
            'denda_karcis_hilang' => 'integer',
            'karcis_hilang' => 'boolean',
            'biaya_total' => 'integer',
            'uang_diterima' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'vehicle_id');
    }

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tariff_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaParkir::class, 'parking_area_id');
    }

    public function petugasMasuk(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_masuk_id');
    }

    public function petugasKeluar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_keluar_id');
    }
}
