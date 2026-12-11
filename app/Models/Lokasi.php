<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'id_lokasi';
    public $timestamps = false;

    protected $fillable = [
        'nama_lokasi',
        'parent_id',
        'tipe'
    ];

    // Ruangan -> gedung induknya
    public function induk()
    {
        return $this->belongsTo(
            Lokasi::class,
            'parent_id',
            'id_lokasi'
        );
    }

    // Gedung -> daftar ruangannya
    public function ruangan()
    {
        return $this->hasMany(
            Lokasi::class,
            'parent_id',
            'id_lokasi'
        )->orderBy('id_lokasi');
    }

    // Lokasi -> daftar pengaduan
    public function pengaduan()
    {
        return $this->hasMany(
            Pengaduan::class,
            'id_lokasi',
            'id_lokasi'
        );
    }

    // Mengambil semua gedung
    public function scopeGedung($query)
    {
        return $query->where('tipe', 'induk')
            ->orderBy('id_lokasi');
    }
}