<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiParkir extends Model
{
    protected $table = 'lokasi_parkir'; 

    protected $fillable = [
        'nama_lokasi', 
        'alamat', 
        'total_kapasitas', 
        'slot_tersedia', 
        'harga_per_jam'
    ];
}