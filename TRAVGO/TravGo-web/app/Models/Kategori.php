<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = [
        'nama',
        'deskripsi',
        'thumbnail',
    ];

    public function pakets()
    {
        return $this->hasMany(Paket::class, 'kategori_id');
    }
}
