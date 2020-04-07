<?php

namespace Rockapps\RkLaravel\Api\Requests\Chat;

use Rockapps\RkLaravel\Api\RequestBase;

class ChatPostRequest extends RequestBase
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'message' => 'required',
            'chat_id' => 'required|integer',
            'type' => 'sometimes'
        ];
    }
}
