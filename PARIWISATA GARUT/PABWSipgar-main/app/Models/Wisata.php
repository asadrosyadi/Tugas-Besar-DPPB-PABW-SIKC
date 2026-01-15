<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'price',
        'price_type', 'quota', 'location', 'image',
        'opening_info', 'category', 'is_active'
    ];

    // protected $casts = [
    //     'price' => 'decimal:2',
    //     'is_active' => 'boolean',
    // ];

    // public function penyedia()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }
    
    public function reviews()
    {
        return $this->hasMany(Review::class, 'service_id')
            ->where('service_type', 'wisata');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active',  1);
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'service');
    }

    public function penyedia_wisata()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tourGuides()
    {
        return $this->hasMany(TourGuide::class);
    }

}
