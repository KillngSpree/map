<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'trip_code',
        'status',
        'start_latitude',
        'start_longitude',
        'end_latitude',
        'end_longitude',
        'start_address',
        'end_address',
        'total_distance',
        'max_speed',
        'avg_speed',
        'duration',
        'started_at',
        'ended_at',
        'notes',
    ];

    protected $casts = [
        'start_latitude'  => 'decimal:8',
        'start_longitude' => 'decimal:8',
        'end_latitude'    => 'decimal:8',
        'end_longitude'   => 'decimal:8',
        'total_distance'  => 'float',
        'max_speed'       => 'float',
        'avg_speed'       => 'float',
        'duration'        => 'integer',
        'started_at'      => 'datetime',
        'ended_at'        => 'datetime',
    ];

    // ─── Boot ──────────────────────────────────────────────────
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($trip) {
            if (empty($trip->trip_code)) {
                $trip->trip_code = 'TRP-' . strtoupper(Str::random(8));
            }
        });
    }

    // ─── Relationships ─────────────────────────────────────────
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class)->orderBy('recorded_at');
    }

    // ─── Helpers ───────────────────────────────────────────────
    public function getDurationFormattedAttribute(): string
    {
        $h = intdiv($this->duration, 3600);
        $m = intdiv($this->duration % 3600, 60);
        $s = $this->duration % 60;
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }
}
