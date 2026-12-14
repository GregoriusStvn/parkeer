<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'activity_logs';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'kategori',
        'aktivitas',
        'meta',
        'ip_address',
        'waktu_aktivitas',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'waktu_aktivitas' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function record(?int $userId, string $kategori, string $aktivitas, ?array $meta = null, ?string $ipAddress = null): self
    {
        return static::create([
            'user_id' => $userId,
            'kategori' => $kategori,
            'aktivitas' => mb_substr($aktivitas, 0, 255),
            'meta' => $meta,
            'ip_address' => $ipAddress,
            'waktu_aktivitas' => now(),
        ]);
    }
}
