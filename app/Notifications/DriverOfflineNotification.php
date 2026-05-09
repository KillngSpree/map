<?php

namespace App\Notifications;

use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class DriverOfflineNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Driver $driver) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'      => 'driver_offline',
            'driver_id' => $this->driver->id,
            'driver'    => $this->driver->user->name,
            'plate'     => $this->driver->vehicle_plate,
            'last_seen' => $this->driver->last_seen_at?->toIso8601String(),
            'message'   => "Driver {$this->driver->user->name} went offline.",
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
