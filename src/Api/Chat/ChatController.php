<?php

namespace Rockapps\RkLaravel\Api\Chat;

use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Api\Requests\Chat\ChatPostRequest;
use Rockapps\RkLaravel\Helpers\Chat;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;
use Auth;
use Illuminate\Http\JsonResponse;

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
     * @transformer \App\Transformers\ChatMessageTransformer
     * @param ChatPostRequest $request
     * @return JsonResponse
     */
    public function store(ChatPostRequest $request)
    {
        $user = Auth::getUser();
        $m = Chat::sendMessage($request->get('message'), $user->id, $request->get('chat_id'));

        $return = fractal($m, new ChatMessageTransformer())->toArray()['data'];
        return $this->successResponse($return, 201);
    }

}
