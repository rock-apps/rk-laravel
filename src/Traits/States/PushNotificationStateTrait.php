<?php


namespace Rockapps\RkLaravel\Traits\States;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Events\PushNotificationFinished;
use Rockapps\RkLaravel\Events\PushNotificationSending;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Services\PushNotificationService;
use SM\Event\TransitionEvent;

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
                'from' => [PushNotification::STATUS_SCHEDULED, PushNotification::STATUS_SENDING],
                'to' => PushNotification::STATUS_FINISHED,
            ],
        ],
        'callbacks' => [
            'after' => [
                'history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@storeHistory',
                ],

                PushNotification::STATUS_SENDING => [
                    'on' => PushNotification::STATUS_SENDING,
                    'do' => self::class . '@afterSENDING',
                    'args' => ['object', 'event'],
                ],
                PushNotification::STATUS_FINISHED => [
                    'on' => PushNotification::STATUS_FINISHED,
                    'do' => self::class . '@afterFINISHED',
                    'args' => ['object', 'event'],
                ],
            ],

            'before' => [
                'before_history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@actionTransition',
                ],
            ],
        ],
    ];

    public function getNextStates(): array
    {
        $transitions = collect(self::$state_machine['transitions']);

        $next_states = [];
        foreach ($transitions as $transition => $values) {

            if (in_array($this->status, $values['from'], true)) {
                $label = null;
                switch ($values['to']) {
//                    case PushNotification::STATUS_FINISHED:
//                    case PushNotification::STATUS_SCHEDULED:
                    case PushNotification::STATUS_SENDING:
                        $label = 'Enviar push notification';
                        break;
                    default:
                        break;
                }
                if ($label) {
                    $next_states[] = [
                        'state' => $values['to'],
                        'label' => $label,
                    ];
                }
            }
        }

        return $next_states;
    }

    public function SENDING(): void
    {
        $this->started_at = now();

        /** @var PushNotificationService $service */
        $service_class = config('rk-laravel.push_notification.service', PushNotificationService::class);
        $service = new $service_class();

        /** @var User[] $users */
        $users = $service::findUsersByKey($this->destination, $this);

        foreach ($users as $user) {
            foreach ($user->devices as $device) {
                $pushMessage = new PushMessage();
                $pushMessage->user_id = $user->id;
                $pushMessage->user_device_id = $device->id;
                $pushMessage->push_notification_id = $this->id;
                $pushMessage->save();
            }
        }
    }

    public static function afterSENDING(PushNotification $pushNotification, TransitionEvent $te): void
    {
        /** @var PushNotificationSending $event */
        $event = config('rk-laravel.push_notification.event_sending', PushNotificationSending::class);
        if ($event) event(new $event($pushNotification));

        $pushNotification->pushMessages()->chunk(200, function (Collection $items) {
            $items->each(function (PushMessage $pushMessage) {
                $pushMessage->send();
            });
        });
    }

    public function FINISHED(): void
    {
        $this->finished_at = now();

        $this->total_count = $this->pushMessagesTotalSuccess();
        $this->total_error = $this->pushMessagesTotalSuccess();
        $this->total_success = $this->pushMessagesTotalSuccess();
        $this->total_waiting = $this->pushMessagesTotalSuccess();
        $this->total_perc = $this->total_count ? $this->total_success / $this->total_count : 0;
    }

    public static function afterFINISHED(PushNotification $pushNotification, TransitionEvent $te): void
    {

        /** @var PushNotificationSending $event */
        $event = config('rk-laravel.push_notification.event_finished', PushNotificationFinished::class);
        if ($event) event(new $event($pushNotification));
    }
}
