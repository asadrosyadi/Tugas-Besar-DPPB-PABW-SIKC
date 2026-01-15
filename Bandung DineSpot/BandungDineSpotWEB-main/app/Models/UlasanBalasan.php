<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanBalasan extends Model
{
    protected $fillable = [
        'ulasan_id',
        'restaurant_id',
        'balasan',
    ];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
