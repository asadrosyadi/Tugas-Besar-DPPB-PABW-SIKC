<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    protected $guarded = [];

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }

    // Compatibility accessor: expose ->nama mapped to nama_poli
    public function getNamaAttribute()
    {
        return $this->attributes['nama_poli'] ?? null;
    }
}
