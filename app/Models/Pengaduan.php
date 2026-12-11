<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Lokasi;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    protected $primaryKey = 'id_pengaduan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_fasilitas',
        'id_lokasi',
        'lokasi',
        'tanggal_pengaduan',
        'deskripsi',
        'foto',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengaduan' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function fasilitas(): BelongsTo
    {
        return $this->belongsTo(Fasilitas::class, 'id_fasilitas', 'id_fasilitas');
    }

    // Relasi ke ruangan yang dipilih pada pengaduan
    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public static function labelStatus(string $status): string
    {
        return $status;
    }
}