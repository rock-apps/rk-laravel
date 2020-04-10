<?php

use Rockapps\RkLaravel\Transformers\PaymentTransformer;
use Rockapps\RkLaravel\Events\ChatMessageSent;
use Rockapps\RkLaravel\Events\PaymentPaid;
use Rockapps\RkLaravel\Events\PaymentRefused;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;
use Rockapps\RkLaravel\Models\User;

return [

    'sentry' => [
        'log_validation_messages' => true,
    ],

    'cache' => [
        'parameters' => ['ttl' => 60]
    ],
    'chat' => [
        'trigger_events' => false,
        'user_model' => User::class,
        'event_chat_message_sent' => ChatMessageSent::class,
        'chat_message_transformer' => ChatMessageTransformer::class,
    ],
    'payment' => [
        'trigger_events' => false,
        'event_payment_paid' => PaymentPaid::class,
        'event_payment_paid_transformer' => PaymentTransformer::class,
        'event_payment_refused' => PaymentRefused::class,
        'event_payment_refused_transformer' => PaymentTransformer::class,
    ],
    'geo' => [
        'trigger_sentry_debug' => false
    ],
];
