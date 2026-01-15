<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservasi extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'restaurant_id',
    'waktu_reservasi',
    'jumlah_tamu',
    'catatan',
    'status',
    'status_kedatangan',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }

        public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function rescheduleRequests()
{
    return $this->hasMany(RescheduleRequest::class);
}

public function balasan()
{
    return $this->hasOne(\App\Models\UlasanBalasan::class);
}



}
