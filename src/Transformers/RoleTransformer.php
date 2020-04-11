<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Role;
use League\Fractal\TransformerAbstract;

class RoleTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Role $role
     * @return array
     */
    public function transform(Role $role)
    {
        $return = [
            'id' => (int)$role->id,
            'name' => (string)$role->name,
            'display_name' => (string)$role->display_name,
            'description' => (string)$role->description,
        ];

        return $return;
    }
}
