<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Musonza\Chat\Models\Conversation;
use Musonza\Chat\Models\Message;

class ChatConversationTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Conversation $conversation
     * @return array
     */
    public function transform(Conversation $conversation)
    {
        $user = \Auth::getUser();
        $conv = \Chat::conversations()->getById($conversation->id);

        $per_page = request()->get('per_page', 10);

        $messages = Message::query()
            ->where('conversation_id', $conversation->id)
            ->count();

        return [
            'id' => $conversation['id'],
            'data' => $conversation['data'],
            'unread' => $user ? \Chat::conversation($conv)->setUser($user)->unreadCount() : null,
            'last_page' => round($messages / $per_page),
            'last_message' => $conversation->last_message ? $conversation->last_message->toArray() : null,
            'users' => \fractal($conversation->users, UserSingleTransformer::class)->toArray()['data'],
        ];
    }
}
