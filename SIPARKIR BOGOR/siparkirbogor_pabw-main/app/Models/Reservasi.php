<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi'; 

    protected $fillable = [
        'user_id',
        'lokasi_id',
        'plat_nomor',
        'lantai',
        'jam_mulai',
        'durasi',
        'tanggal_reservasi',
        'status',
    ];

    public function lokasi()
    {
        return $this->belongsTo(LokasiParkir::class, 'lokasi_id', 'id');
    }
}