<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'event_type',
        'metadata',
        'ip_address',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Log a driver activity event.
     */
    public static function log(int $driverId, string $eventType, array $metadata = [], ?string $ip = null): self
    {
        return static::create([
            'driver_id'  => $driverId,
            'event_type' => $eventType,
            'metadata'   => $metadata,
            'ip_address' => $ip ?? request()->ip(),
        ]);
    }
}
