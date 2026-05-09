<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast whenever a driver's location is updated.
 * Emitted on both the driver's private channel and the admin presence channel.
 */
class LocationUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Driver $driver) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("driver.{$this->driver->id}"),
            new PresenceChannel('drivers'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'location.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'driver_id'   => $this->driver->id,
            'name'        => $this->driver->user->name,
            'latitude'    => (float) $this->driver->current_latitude,
            'longitude'   => (float) $this->driver->current_longitude,
            'speed'       => $this->driver->current_speed,
            'heading'     => $this->driver->current_heading,
            'status'      => $this->driver->status,
            'sos_active'  => $this->driver->sos_active,
            'last_seen'   => $this->driver->last_seen_at?->toIso8601String(),
            'vehicle'     => [
                'plate' => $this->driver->vehicle_plate,
                'type'  => $this->driver->vehicle_type,
                'model' => $this->driver->vehicle_model,
            ],
        ];
    }
}
