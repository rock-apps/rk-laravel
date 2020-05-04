<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Musonza\Chat\Models\Conversation;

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
//        if ($user->isCliente()) {
//            $image = $company->image_1;
//            $title = $company->name;
//        } else {
//            $image = $cliente->photo;
//            $title = $cliente->name;
//        }

        # TODO: Nada testado
        $user = \Auth::getUser();
        $conv = \Chat::conversations()->getById($conversation->id);

        return [
            'id' => $conversation['id'],
            'data' => $conversation['data'],
            'unread' => $user ? \Chat::conversation($conv)->setUser($user)->unreadCount() : null,
            'last_message' => $conversation->last_message ? $conversation->last_message->toArray() : null,
            'users' => \fractal($conversation->users, UserSingleTransformer::class)->toArray()['data'],
//            'image' => $image,
//            'title' => $title,
        ];
    }
}
