<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;


class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'service_type',
        'service_id',
        'service_name',
        'price',
        'quantity',
        'start_date', // 🔥 TAMBAHKAN
        'end_date',   // 🔥 TAMBAHKAN
        'subtotal'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    
        public function wisata()
        {
            return $this->belongsTo(Wisata::class, 'service_id');
        }

     public function review()
    {
        return $this->hasOne(Review::class, 'service_id', 'service_id')
            ->where('service_type', $this->service_type);
    }

    public function service(): MorphTo
    {
        return $this->morphTo(
            name: 'service',
            type: 'service_type',
            id: 'service_id'
        );
    }
}
