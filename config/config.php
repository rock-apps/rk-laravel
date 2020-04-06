<?php

use Rockapps\RkLaravel\Events\ChatMessageSent;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;

return [

    'cache' => [
        'parameters' => ['ttl' => 60]
    ],
    'chat' => [
        'event_chat_message_sent' => ChatMessageSent::class,
        'chat_message_transformer' => ChatMessageTransformer::class,
    ]
];
