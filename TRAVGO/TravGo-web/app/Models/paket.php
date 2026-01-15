<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paket extends Model
{
    protected $table = 'pakets';

    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'durasi_hari',
        'harga',
        'thumbnail',
        'aktif',
        'hotel_nama',
        'rating',
        'kapasitas',
        'has_wifi',
        'has_pool',
        'has_restaurant',
    ];

    public function kategori()
    {
    return $this->belongsTo(\App\Models\Kategori::class, 'kategori_id');
    }

    public function pemesanans()
    {
        return $this->hasMany(\App\Models\Pemesanan::class);
    }

    public function ulasans()
    {
        return $this->hasMany(\App\Models\Ulasan::class);
    }

}
