<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RescheduleRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservasi_id',
        'jadwal_lama',
        'jadwal_baru',
        'alasan',
        'status',
        'ditanggapi_pada',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}

