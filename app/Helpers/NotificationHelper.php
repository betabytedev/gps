<?php

use Illuminate\Support\Facades\Broadcast;

if (!function_exists('sendDesktopNotification')) {
    /**
     * Send a desktop notification.
     *
     * @param string $title
     * @param string $message
     * @param string|null $type (success, error, info)
     */
    function sendDesktopNotification($title, $message, $type = 'info') {
        // Broadcast an event (you can create a generic event for notifications)
        event(new \App\Events\DesktopNotificationEvent($title, $message, $type));
    }
}
