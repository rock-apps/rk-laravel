<?php


namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Models\User;

trait PushNotificationStateTrait
{
    public static $state_machine = [
        // class of your domain object
        'class' => PushNotification::class,

        // name of the graph (default is "default")
        'graph' => 'push_notification',

        // property of your object holding the actual state (default is "state")
        'property_path' => 'status',

        // list of all possible states
        'states' => [
            PushNotification::STATUS_FINISHED,
            PushNotification::STATUS_SCHEDULED,
            PushNotification::STATUS_SENDING,
        ],

        // list of all possible transitions
        'transitions' => [
            PushNotification::STATUS_SENDING => [
                'from' => [PushNotification::STATUS_SCHEDULED],
                'to' => PushNotification::STATUS_SENDING,
            ],
            PushNotification::STATUS_FINISHED => [
                'from' => [PushNotification::STATUS_SENDING],
                'to' => PushNotification::STATUS_FINISHED,
            ],
        ],
        'callbacks' => [
            'after' => [
                'history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@storeHistory',
                ],
            ],

            'before' => [
                'before_history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@actionTransition',
                ],
            ],
        ],
    ];

    public function SENDING()
    {
        $this->started_at = now();
        $available_destinations = config('rk-laravel.push_notification.destination');

        if (!array_key_exists($this->destination, $available_destinations)) {
            throw new ResourceException('O grupo de destinaríos não foi configurado.');
        }

        /** @var User[] $users */
        $users = $available_destinations[$this->destination];
        $data = [];
        foreach ($users as $user) {

            foreach ($user->devices as $device) {
                $data[] = [
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'push_notification_id' => $this->id,
                ];
            }
        }

        PushMessage::insert($data);
    }

    public function FINISHED()
    {
        $this->finished_at = now();
    }

}
