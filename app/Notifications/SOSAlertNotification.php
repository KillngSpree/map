<?php

namespace App\Notifications;

use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class SOSAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Driver $driver,
        public readonly float $latitude,
        public readonly float $longitude
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'      => 'sos_alert',
            'driver_id' => $this->driver->id,
            'driver'    => $this->driver->user->name,
            'plate'     => $this->driver->vehicle_plate,
            'latitude'  => $this->latitude,
            'longitude' => $this->longitude,
            'maps_url'  => "https://www.google.com/maps?q={$this->latitude},{$this->longitude}",
            'message'   => "⚠️ SOS ALERT from driver {$this->driver->user->name}! Location: {$this->latitude}, {$this->longitude}",
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
