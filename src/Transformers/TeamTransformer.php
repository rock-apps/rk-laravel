<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Team;
use Rockapps\RkLaravel\Models\User;

class TeamTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Team $team
     * @return array
     */
    public function transform(Team $team)
    {
        return [
            'id' => (int)$team->id,
            'slug' => (string)$team->slug, //'required|string|max:100',
            'type' => (string)$team->type, //'required|string|max:190',
            'name' => (string)$team->name, //'required|string|max:190',
            'short_name' => (string)$team->short_name, //'required|string|max:190',
            'description' => (string)$team->description, //'nullable',
            'object_type' => (string)$team->object_type, //'nullable',
            'active' => (bool)$team->active, //'boolean|required',
            'system' => (bool)$team->system, //'boolean|required',
            'readonly' => (bool)$team->readonly, //'boolean|required',
            'color' => (string)$team->color, //'nullable',
            'back_color' => (string)$team->back_color, //'nullable',
            'icon' => (string)$team->icon, //'nullable',
            'icon_family' => (string)$team->icon_family, //'nullable',
            'sequence' => $team->parent_id, //'nullable|numeric',
            'parent_id' => $team->parent_id, //'nullable|numeric',
            'company_id' => $team->company_id, //'nullable|numeric',
            'tenant_id' => $team->tenant_id, //'nullable|numeric',
            'user_id' => $team->user_id, //'nullable|numeric',
            'meta' => $team->meta, //'nullable|numeric',
            'users_count' => $team->users->count(),
            'users' => $team->users ? $team->users->map(function (User $user) {
                return $user->transform(UserSingleTransformer::class);
            }) : null,
            'deleted_at' => (string)$team->deleted_at,
            'created_at' => (string)$team->created_at,
            'updated_at' => (string)$team->updated_at,
        ];
    }
}

