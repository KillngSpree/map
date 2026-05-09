<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'trip_id',
        'latitude',
        'longitude',
        'speed',
        'heading',
        'accuracy',
        'altitude',
        'distance_from_prev',
        'recorded_at',
    ];

    protected $casts = [
        'latitude'           => 'decimal:8',
        'longitude'          => 'decimal:8',
        'speed'              => 'float',
        'heading'            => 'float',
        'accuracy'           => 'float',
        'altitude'           => 'float',
        'distance_from_prev' => 'float',
        'recorded_at'        => 'datetime',
    ];

    // ─── Relationships ─────────────────────────────────────────
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
