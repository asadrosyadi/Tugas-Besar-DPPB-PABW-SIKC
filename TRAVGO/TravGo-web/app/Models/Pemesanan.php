<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'user_id',
        'paket_id',
        'nama_pemesan',
        'no_hp',
        'tanggal_berangkat',
        'jumlah_orang',
        'harga_satuan',
        'total_harga',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_berangkat' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }
}
