<?php

namespace Rockapps\RkLaravel\Api\Comment;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @queryParam id required integer,
 * @bodyParam comment required string,
 */
class CommentModelSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'comment' => 'required|string',
        ];
    }
}
