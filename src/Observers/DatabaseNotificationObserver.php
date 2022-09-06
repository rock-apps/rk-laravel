<?php

namespace Rockapps\RkLaravel\Observers;

use Illuminate\Notifications\DatabaseNotification;
use Rockapps\RkLaravel\Events\NotificationCreated;
use Rockapps\RkLaravel\Models\User;

class DatabaseNotificationObserver
{
    public function created(DatabaseNotification $notification): void
    {
        $notifiable = $notification->notifiable()->get();

        if ($notifiable instanceof User) {
            event(new NotificationCreated($notifiable));
        }
    }

    public function saved(DatabaseNotification $notification): void
    {
        $notifiable = $notification->notifiable()->get();

        if ($notifiable instanceof User) {
            event(new NotificationCreated($notifiable));
        }
    }
}
