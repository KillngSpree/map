<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geofence extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'center_latitude',
        'center_longitude',
        'radius_meters',
        'color',
        'is_active',
        'alert_on_enter',
        'alert_on_exit',
    ];

    protected $casts = [
        'center_latitude'  => 'decimal:8',
        'center_longitude' => 'decimal:8',
        'radius_meters'    => 'integer',
        'is_active'        => 'boolean',
        'alert_on_enter'   => 'boolean',
        'alert_on_exit'    => 'boolean',
    ];

    /**
     * Check if a coordinate is inside this geofence.
     */
    public function containsPoint(float $lat, float $lng): bool
    {
        $distance = Driver::haversineDistance(
            (float) $this->center_latitude,
            (float) $this->center_longitude,
            $lat,
            $lng
        );
        return $distance <= $this->radius_meters;
    }
}
