<?php

namespace Rockapps\RkLaravel\Api\Chat;

use Auth;
use Illuminate\Http\JsonResponse;
use Musonza\Chat\Models\Message;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Chat;
use Rockapps\RkLaravel\Transformers\ChatConversationTransformer;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;

/**
 * @group Chat
 *
 * Chat API Requests
 */
class ChatController extends ControllerBase
{
    /**
     * Send new Chat Message
     *
     * @bodyParam message string required
     * @bodyParam chat_id int required
     * @bodyParam type string
     * @transformer \Rockapps\RkLaravel\Transformers\ChatMessageTransformer
     * @param ChatPostRequest $request
     * @return JsonResponse
     */
    public function store(ChatPostRequest $request)
    {
        $user = Auth::getUser();

        $conversation = \Chat::conversations()->getById($request->get('chat_id'));

        if (!$conversation->users()->where('user_id', $user->id)) {
            throw new ResourceException('Usuário não percente a esse chat');
        };

        $m = Chat::sendMessage($request->get('message'), $user->id, $request->get('chat_id'));

        return $this->showOne($m, 201, ChatMessageTransformer::class);
    }

    /**
     * Get Chat Messages from Conversation
     *
     *
     * @transformer \App\Transformers\ChatMessageTransformer
     * @param $chat_id
     * @param $page
     * @return JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function indexMessages($chat_id, $page)
    {
        $user = Auth::getUser();

        $conversation = \Chat::conversations()->getById($chat_id);

        if (!$conversation->users()->where('user_id', $user->id)) {
            throw new ResourceException('Usuário não percente a esse chat');
        };

        \Chat::conversation($conversation)->setUser($user)->readAll();

        $builder = Message::query()
            ->where('conversation_id', $conversation->id)
            ->orderByDesc('id');

        $messages = $this->paginateBuilder($builder);

        return $this->showAll($messages, 200, ChatMessageTransformer::class);
    }

    /**
     * Get All Chat Rooms
     *
     * @transformer \App\Transformers\ChatMessageTransformer
     * @return JsonResponse|\Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index()
    {
        $user = Auth::getUser();
        $conversations = \Chat::conversations()->setUser($user)->get();

//        dd($conversations);
        return $this->showAll($conversations, 201, ChatConversationTransformer::class);
    }

}
