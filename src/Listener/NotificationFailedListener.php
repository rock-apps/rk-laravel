<?php

namespace Rockapps\RkLaravel\Listener;


use Illuminate\Notifications\Events\NotificationFailed;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Rockapps\RkLaravel\Models\User;

class NotificationFailedListener
{
    /**
     * Handle the event.
     *
     * @param  NotificationFailed  $event
     * @return void
     */
    public function handle(NotificationFailed $event)
    {
        /**
         *
         *
         * Lembrar de registar em EventServiceProvider
         *
         * protected $listen = [
         *     NotificationFailed::class => [
         *     NotificationFailedListener::class,
         *   ],
         * ];
         *
         */
        if (empty($event->data['exception'])) {
            return;
        }
        $exception = $event->data['exception'];

        if ($event->notifiable instanceof User) {
            $user = $event->notifiable;

            if ($exception instanceof NotFound)  {
//                $user->fcm_token = null;
//                $user->save();
            }
        }
    }
}
