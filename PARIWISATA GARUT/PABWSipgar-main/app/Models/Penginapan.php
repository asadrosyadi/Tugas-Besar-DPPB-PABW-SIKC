<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'location',
        'facilities', 'image', 'is_active'
    ];

    // public function penyedia()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active',  1);
    }

    public function penyedia_penginapan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviews()
{
    return $this->hasMany(Review::class, 'service_id')
        ->where('service_type', 'penginapan');
}
}
