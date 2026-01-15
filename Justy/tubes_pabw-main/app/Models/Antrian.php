<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    protected $table = 'antrians';

    protected $fillable = [
        'user_id',
        'puskesmas_id',
        'poli_id',
        'dokter_id',
        'queue_date',
        'queue_number',
        'scheduled_at',
        'status',
        'notes',        
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'queue_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }
}
