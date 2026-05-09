<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast when driver status changes (online/offline/moving/SOS).
 */
class DriverStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Driver $driver,
        public readonly string $previousStatus
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('drivers'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'driver.status';
    }

    public function broadcastWith(): array
    {
        return [
            'driver_id'       => $this->driver->id,
            'name'            => $this->driver->user->name,
            'status'          => $this->driver->status,
            'previous_status' => $this->previousStatus,
            'sos_active'      => $this->driver->sos_active,
            'last_seen'       => $this->driver->last_seen_at?->toIso8601String(),
        ];
    }
}
