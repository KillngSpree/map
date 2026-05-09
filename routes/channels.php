<?php

use Illuminate\Support\Facades\Broadcast;

/**
 * Presence channel: admin sees all drivers in real-time.
 */
Broadcast::channel('drivers', function ($user) {
    if ($user->isAdmin()) {
        return ['id' => $user->id, 'name' => $user->name, 'role' => 'admin'];
    }
    return false;
});

/**
 * Private channel: each driver can only subscribe to their own channel.
 */
Broadcast::channel('driver.{driverId}', function ($user, $driverId) {
    return $user->driver?->id === (int) $driverId || $user->isAdmin();
});

/**
 * Admin notification channel.
 */
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
