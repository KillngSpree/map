<?php

namespace App\Notifications;

use App\Models\Driver;
use App\Models\Geofence;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class GeofenceViolationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Driver   $driver,
        public readonly Geofence $geofence,
        public readonly string   $action // 'enter' | 'exit'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        $verb = $this->action === 'enter' ? 'entered' : 'exited';
        return [
            'type'       => 'geofence_violation',
            'driver_id'  => $this->driver->id,
            'driver'     => $this->driver->user->name,
            'geofence'   => $this->geofence->name,
            'action'     => $this->action,
            'message'    => "Driver {$this->driver->user->name} {$verb} geofence: {$this->geofence->name}",
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
