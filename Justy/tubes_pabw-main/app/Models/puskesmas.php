<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Puskesmas extends Model
{
    protected $guarded = [];

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }

    // Compatibility accessor: some views expect ->nama
    public function getNamaAttribute()
    {
        return $this->attributes['nama_puskesmas'] ?? null;
    }
}
