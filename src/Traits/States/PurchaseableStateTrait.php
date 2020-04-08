<?php


namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\Tests\Models\Order;

trait PurchaseableStateTrait
{

    public static $state_machine = [
        // class of your domain object
//        'class' => PurchaseableInterface::class,
        'class' => Order::class,

        // name of the graph (default is "default")
        'graph' => 'purchaseable',

        // property of your object holding the actual state (default is "state")
        'property_path' => 'status',

        // list of all possible states
        'states' => [
            PurchaseableInterface::STATUS_BLOCKED,
            PurchaseableInterface::STATUS_CONFIRMED,
            PurchaseableInterface::STATUS_PENDING,
        ],

        // list of all possible transitions
        'transitions' => [
            PurchaseableInterface::STATUS_CONFIRMED => [
                'from' => [PurchaseableInterface::STATUS_PENDING, PurchaseableInterface::STATUS_BLOCKED],
                'to' => PurchaseableInterface::STATUS_CONFIRMED,
            ],
            PurchaseableInterface::STATUS_BLOCKED => [
                'from' => [PurchaseableInterface::STATUS_PENDING, PurchaseableInterface::STATUS_CONFIRMED],
                'to' => PurchaseableInterface::STATUS_BLOCKED,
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

}
