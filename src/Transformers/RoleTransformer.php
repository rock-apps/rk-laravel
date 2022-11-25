<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Role;


class RoleTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Role $role
     * @return array
     */
    public function transform(Role $role): array
    {
        $perms = [];

        foreach ($role->perms as $permission) {
            $perms[$permission->name] = $role->hasPermission($permission->name);
        }

        return [
            'id' => (int)$role->id,
            'name' => (string)$role->name,
            'system' => (bool)$role->system,
            'display_name' => (string)$role->display_name,
            'description' => (string)$role->description,
            'permissions' => $perms,
            'created_at' => (string)$role->created_at,
            'updated_at' => (string)$role->updated_at,

        ];
    }
}
