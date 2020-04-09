<?php


namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeTransaction;
use Rockapps\RkLaravel\Models\Subscription;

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
            subscription::STATUS_TRAILING,
            subscription::STATUS_PAID,
            subscription::STATUS_PENDING_PAYMENT,
            subscription::STATUS_UNPAID,
            subscription::STATUS_CANCELED,
            subscription::STATUS_ENDED,
        ],

        // list of all possible transitions
        'transitions' => [
//            Subscription::STATUS_REFUNDED => [
//                'from' => [Subscription::STATUS_PAID, Subscription::STATUS_PENDING_REFUND],
//                'to' => Subscription::STATUS_REFUNDED,
//            ],
//            Subscription::STATUS_PROCESSING => [
//                'from' => [Subscription::STATUS_NOT_STARTED, Subscription::STATUS_WAITING_SUBSCRIPTION],
//                'to' => Subscription::STATUS_PROCESSING,
//            ],
//            Subscription::STATUS_PAID => [
//                'from' => [Subscription::STATUS_NOT_STARTED, Subscription::STATUS_WAITING_SUBSCRIPTION, Subscription::STATUS_PROCESSING],
//                'to' => Subscription::STATUS_PAID,
//            ],
//            Subscription::STATUS_REFUSED => [
//                'from' => [Subscription::STATUS_NOT_STARTED, Subscription::STATUS_WAITING_SUBSCRIPTION, Subscription::STATUS_PROCESSING],
//                'to' => Subscription::STATUS_REFUSED,
//            ],
//            Subscription::STATUS_CANCELED => [
//                'from' => [
//                    Subscription::STATUS_WAITING_SUBSCRIPTION,
//                    Subscription::STATUS_PROCESSING,
//                    Subscription::STATUS_NOT_STARTED,
//                    Subscription::STATUS_PAID,
//                ],
//                'to' => Subscription::STATUS_CANCELED,
//            ],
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

    public function CANCELED()
    {
        if (!in_array($this->gateway, [self::GATEWAY_BANK_TRANSFER, self::GATEWAY_CASH, self::GATEWAY_FATURA])) {
            throw new ResourceException('Não é possível cancelar um pagamento de gateway externo. Utilize a opção de reembolso.');
        }
        $this->paid_at = null;
        $this->changePurchaseableStatus(false);

        if ($this->pgm_transaction_id) {
            if ($this->gateway === self::GATEWAY_PAGARME_CC && in_array($this->status, [self::STATUS_PROCESSING, self::STATUS_PAID])) {
                PagarMeTransaction::refundTransaction($this);
            }
        }
    }

    public function REFUNDED()
    {
        if (!in_array($this->gateway, [self::GATEWAY_PAGARME_CC])) {
            throw new ResourceException('Não é possível reembolsar um pagamento sem ser por cartão de crédito. Utilize a opção de cancelamento.');
        }
        $this->paid_at = null;
        $this->changePurchaseableStatus(false);

        if ($this->pgm_transaction_id) {

            if ($this->gateway === self::GATEWAY_PAGARME_CC && in_array($this->status, [self::STATUS_PROCESSING, self::STATUS_PAID])) {
                PagarMeTransaction::refundTransaction($this);
            }
        }
    }

    public function REFUSED()
    {
        $this->paid_at = null;

        if (config('rk-laravel.subscription.trigger_events')) {
            $class = config('rk-laravel.subscription.event_subscription_refused');
            event(new $class($this));
        }

        $this->changePurchaseableStatus(false);
    }

    public function PAID()
    {
        $this->paid_at = now();

        if (config('rk-laravel.subscription.trigger_events')) {
            $class = config('rk-laravel.subscription.event_subscription_paid');
            event(new $class($this));
        }

        $this->changePurchaseableStatus(true);
    }

    public function PROCESSING()
    {

    }

}
