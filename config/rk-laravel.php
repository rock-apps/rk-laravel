<?php

use Rockapps\RkLaravel\Events\ChatMessageSent;
use Rockapps\RkLaravel\Events\PaymentPaid;
use Rockapps\RkLaravel\Events\PaymentRefused;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\ChatConversationTransformer;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;
use Rockapps\RkLaravel\Transformers\PaymentTransformer;

return [

    'sentry' => [
        'log_validation_messages' => true,
        'log_pagarme_webhook' => true,
        'log_all_request' => false,
        'log_user_token' => false,
    ],

    'cache' => [
        'parameters' => ['ttl' => 60]
    ],
    'sign_up' => [
        'allowed_roles' => ['customer'],
        'user_activation_notification' => \Rockapps\RkLaravel\Notifications\UserEmailActivation::class,
        'two_factor_enabled' => false,
        'two_factor_notification' => \Rockapps\RkLaravel\Notifications\UserEmailActivation::class,
    ],
    'chat' => [
        'trigger_events' => false,
        'user_model' => User::class,
        'event_chat_message_sent' => ChatMessageSent::class,
        'chat_message_transformer' => ChatMessageTransformer::class,
        'chat_conversation_transformer' => ChatConversationTransformer::class,
    ],
    'payment' => [
        'trigger_events' => false,
        'commit_on_failed_payment' => true,
        'event_payment_paid' => PaymentPaid::class,
        'event_payment_paid_transformer' => PaymentTransformer::class,
        'event_payment_refused' => PaymentRefused::class,
        'event_payment_refused_transformer' => PaymentTransformer::class,
    ],
    'bank_transfer' => [
        'trigger_events' => false,
        'event_bank_transfer_pending_transfer' => PaymentPaid::class,
        'event_bank_transfer_transferred' => \Rockapps\RkLaravel\Events\BankTransferTransferred::class,
        'event_bank_transfer_failed' => PaymentPaid::class,
        'event_bank_transfer_processing' => PaymentPaid::class,
        'event_bank_transfer_canceled' => PaymentRefused::class,
        'pgm_receiver_transfer_interval' => 'monthly',
        'pgm_receiver_transfer_enabled' => true,
        'pgm_receiver_transfer_day' => 5,
        'transformer' => \Rockapps\RkLaravel\Transformers\BankTransferTransformer::class,
    ],
    'configuration' => [
        'default' => [
            'key' => 'valor'
        ],
        'errors' => [
            'hide_dev_errors' => true,
            '500' => 'Ocorreu um erro no servidor. Já estamos trabalhando na resolução do problema',
        ],
    ],
    'address' => [
        'decode_lat_lng' => false,
    ],
    'user' => [
        'model' => User::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\UserFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\UserTransformer::class,
    ],
    'company' => [
        'model' => \Rockapps\RkLaravel\Models\Company::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\CompanyFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\CompanyTransformer::class,
    ],
    'product' => [
        'model' => \Rockapps\RkLaravel\Models\Product::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\ProductFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\ProductTransformer::class,
    ],
    'order' => [
        'model' => \Rockapps\RkLaravel\Models\Order::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\OrderFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\OrderTransformer::class,
    ],
    'order_item' => [
        'model' => \Rockapps\RkLaravel\Models\OrderItem::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\OrderItemFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\OrderItemTransformer::class,
    ],
    'order_condition' => [
        'model' => \Rockapps\RkLaravel\Models\OrderCondition::class,
        'filter' => \Rockapps\RkLaravel\ModelFilters\OrderConditionFilter::class,
        'transformer' => \Rockapps\RkLaravel\Transformers\OrderConditionTransformer::class,
    ],
    'rating' => [
        'transformer' => \Rockapps\RkLaravel\Transformers\RatingTransformer::class
    ],
    'push_notification' => [
        'service' => \Rockapps\RkLaravel\Helpers\PushNotificationService::class,
        'queue' => 'default',
        'remove_device_on_error' => true,
        'send_to_sentry_on_error' => false,
    ]
];
