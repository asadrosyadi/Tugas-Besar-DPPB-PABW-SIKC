<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokter extends Model
{
    protected $fillable = [
    'nama_dokter','No_Telp','jenis_kelamin','puskesmas_id','poli_id'
];

    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    // Compatibility accessor: expose ->nama mapped to nama_dokter
    public function getNamaAttribute()
    {
        return $this->attributes['nama_dokter'] ?? null;
    }
}
