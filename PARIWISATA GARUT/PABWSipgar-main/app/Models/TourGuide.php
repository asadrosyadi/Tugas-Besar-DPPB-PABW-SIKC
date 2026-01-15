<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description',
        'location', 'price_per_day',
        'languages', 'experience_years',
        'image', 'is_active'
    ];

    public function penyedia()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function wisata()
    {
        return $this->belongsToMany(Wisata::class, 'tour_guide_wisata')
                    ->withPivot('is_active', 'joined_at')
                    ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(TourGuideReview::class);
    }

}
