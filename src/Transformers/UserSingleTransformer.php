<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Models\User;

class UserSingleTransformer extends TransformerBase
{
    public function transform(User $user)
    {
        return [
            'id' => (int)$user->id,
            'name' => (string)$user->name,
            'photo' => (string)$user->photo,
        ];
    }
}
