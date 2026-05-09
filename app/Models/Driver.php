<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_id',
        'phone',
        'license_number',
        'license_expiry',
        'vehicle_plate',
        'vehicle_type',
        'vehicle_color',
        'vehicle_model',
        'status',
        'current_latitude',
        'current_longitude',
        'current_speed',
        'current_heading',
        'last_seen_at',
        'sos_active',
        'notes',
    ];

    protected $casts = [
        'current_latitude'  => 'decimal:8',
        'current_longitude' => 'decimal:8',
        'current_speed'     => 'float',
        'current_heading'   => 'float',
        'last_seen_at'      => 'datetime',
        'license_expiry'    => 'date',
        'sos_active'        => 'boolean',
    ];

    // ─── Relationships ─────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class)->orderByDesc('recorded_at');
    }

    public function latestLocation()
    {
        return $this->hasOne(Location::class)->latestOfMany('recorded_at');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class)->orderByDesc('started_at');
    }

    public function activeTrip()
    {
        return $this->hasOne(Trip::class)->where('status', 'active')->latestOfMany('started_at');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class)->orderByDesc('created_at');
    }

    // ─── Helpers ───────────────────────────────────────────────
    public function isOnline(): bool
    {
        return $this->status === 'online' || $this->status === 'moving';
    }

    public function isMoving(): bool
    {
        return $this->status === 'moving';
    }

    /**
     * Calculate distance between two GPS coordinates using Haversine formula.
     */
    public static function haversineDistance(
        float $lat1, float $lon1,
        float $lat2, float $lon2
    ): float {
        $R = 6371000; // Earth radius in metres
        $φ1 = deg2rad($lat1);
        $φ2 = deg2rad($lat2);
        $Δφ = deg2rad($lat2 - $lat1);
        $Δλ = deg2rad($lon2 - $lon1);

        $a = sin($Δφ / 2) ** 2 + cos($φ1) * cos($φ2) * sin($Δλ / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $R * $c; // metres
    }

    /**
     * Get status badge CSS classes.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'online'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
            'moving'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            'offline' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
            default   => 'bg-slate-100 text-slate-600',
        };
    }
}
