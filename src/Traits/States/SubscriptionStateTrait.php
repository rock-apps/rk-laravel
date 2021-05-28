<?php


namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeSubscription;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Services\SubscriptionService;
use SM\Event\TransitionEvent;

trait SubscriptionStateTrait
{
    public static $state_machine = [
        // class of your domain object
        'class' => Subscription::class,

        // name of the graph (default is "default")
        'graph' => 'subscription',

        // property of your object holding the actual state (default is "state")
        'property_path' => 'status',

        // list of all possible states
        'states' => [
            subscription::STATUS_NOT_STARTED,
            subscription::STATUS_ACTIVE_MANUAL,
            subscription::STATUS_TRIALING,
            subscription::STATUS_PAID,
            subscription::STATUS_PENDING_PAYMENT,
            subscription::STATUS_UNPAID,
            subscription::STATUS_CANCELED,
            subscription::STATUS_ENDED,
        ],

        // list of all possible transitions
        'transitions' => [
//            Subscription::STATUS_NOT_STARTED => [
//                'from' => [STATUS_NOT_STARTED, Subscription::STATUS_PENDING_REFUND],
//                'to' => Subscription::STATUS_REFUNDED,
//            ],
//            Subscription::STATUS_PROCESSING => [
//                'from' => [Subscription::STATUS_NOT_STARTED, Subscription::STATUS_WAITING_SUBSCRIPTION],
//                'to' => Subscription::STATUS_PROCESSING,
//            ],
            Subscription::STATUS_UNPAID => [
                'from' => [Subscription::STATUS_NOT_STARTED],
                'to' => Subscription::STATUS_UNPAID,
            ],
            Subscription::STATUS_TRIALING => [
                'from' => [Subscription::STATUS_NOT_STARTED],
                'to' => Subscription::STATUS_TRIALING,
            ],
            Subscription::STATUS_CANCELED => [
                'from' => [Subscription::STATUS_PAID, Subscription::STATUS_ACTIVE_MANUAL],
                'to' => Subscription::STATUS_CANCELED,
            ],
            Subscription::STATUS_PAID => [
                'from' => [Subscription::STATUS_NOT_STARTED, Subscription::STATUS_TRIALING, Subscription::STATUS_PENDING_PAYMENT, Subscription::STATUS_UNPAID],
                'to' => Subscription::STATUS_PAID,
            ],
            Subscription::STATUS_ACTIVE_MANUAL => [
                'from' => [
                    subscription::STATUS_NOT_STARTED,
                    Subscription::STATUS_ACTIVE_MANUAL,
                ],
                'to' => Subscription::STATUS_ACTIVE_MANUAL,
            ],
            Subscription::STATUS_ENDED => [
                'from' => [
                    subscription::STATUS_TRIALING,
                    subscription::STATUS_PAID,
                    Subscription::STATUS_ACTIVE_MANUAL,
                ],
                'to' => Subscription::STATUS_ENDED,
            ],
        ],
        'callbacks' => [
            'after' => [
                'history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@storeHistory',
                ],
            ],
            Subscription::STATUS_ENDED => [
                'on' => Subscription::STATUS_ENDED,
                'do' => 'Rockapps\RkLaravel\Traits\States\OrderStateTrait@afterENDED',
                'args' => ['object', 'event'],
            ],
            'before' => [
                'before_history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@actionTransition',
                ],
            ],
        ],
    ];

    /**
     * @param Subscription $subscription
     * @param TransitionEvent $event
     * @return bool
     */
    public static function afterENDED(Subscription $subscription, TransitionEvent $event)
    {
        /** @var SubscriptionService $service */
        $service = config('rk-laravel.subscription.service');
        if(!$service) throw new ResourceException('rk-laravel.subscription.service não definido');

        return $service::onEnded($subscription);
    }

    public function TRIALING()
    {

    }

    public function ACTIVE_MANUAL()
    {
        $this->renewed_at = now();
    }

    public function UNPAID()
    {

    }

    public function PAID()
    {
        $this->renewed_at = now();
    }

    public function CANCELED()
    {

        if ($this->gateway === Subscription::GATEWAY_PAGARME) {
            PagarMeSubscription::cancel($this);
        }

        if (!$this->current_period_end) $this->current_period_end = now();
        $this->expired_at = now();
    }

    public function ENDED()
    {
        $this->expired_at = now();
        $this->current_period_end = now();
    }

}
