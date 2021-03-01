<?php

namespace Rockapps\RkLaravel\Api\Chat;

use Auth;
use Illuminate\Http\JsonResponse;
use Musonza\Chat\Models\Message;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Chat;
use Rockapps\RkLaravel\Transformers\ChatConversationTransformer;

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
     * @param $chat_id
     * @return JsonResponse
     */
    public function storeMessage(ChatPostRequest $request, $chat_id)
    {
        $user = Auth::getUser();

        $conversation = \Chat::conversations()->getById($chat_id);

        if (!$conversation->users()->where('user_id', $user->id)) {
            throw new ResourceException('Usuário não percente a esse chat');
        }

        $m = Chat::sendMessage($request->get('message'), $user->id, $request->get('chat_id'));

        return $this->showOne($m, 201, config('rk-laravel.chat.chat_message_transformer'));
    }

    /**
     * Get Chat Messages from Conversation
     *
     *
     * @transformer \Rockapps\RkLaravel\Transformers\ChatMessageTransformer
     * @param $chat_id
     * @return JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function showMessages($chat_id)
    {
        $user = Auth::getUser();

        $conversation = \Chat::conversations()->getById($chat_id);

        if (!$conversation->users()->where('user_id', $user->id)) {
            throw new ResourceException('Usuário não percente a esse chat');
        }

        \Chat::conversation($conversation)->setUser($user)->readAll();

        $messages = Message::query()
            ->where('conversation_id', $conversation->id)
            ->get();

        return $this->showAll($messages, 200, config('rk-laravel.chat.chat_message_transformer'));
    }


    /**
     * Get Chat Messages from Conversation
     *
     *
     * @transformer \Rockapps\RkLaravel\Transformers\ChatMessageTransformer
     * @param $chat_id
     * @return JsonResponse
     */
    public function show($chat_id)
    {
        $user = Auth::getUser();

        $conversation = \Chat::conversations()->getById($chat_id);

        if (!$conversation->users()->where('user_id', $user->id)) {
            throw new ResourceException('Usuário não percente a esse chat');
        }

        return $this->showOne($conversation, 200, config('rk-laravel.chat.chat_conversation_transformer'));
    }

    /**
     * Get All Chat Rooms
     *
     * @transformer \Rockapps\RkLaravel\Transformers\ChatMessageTransformer
     * @return JsonResponse|\Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index()
    {
        $user = Auth::getUser();
        /** @var \Illuminate\Pagination\LengthAwarePaginator $conversations */
        $conversations =collect(\Chat::conversations()->setUser($user)->get()->items());

        return $this->showAll($conversations, 200, config('rk-laravel.chat.chat_conversation_transformer', ChatConversationTransformer::class));
    }

}
