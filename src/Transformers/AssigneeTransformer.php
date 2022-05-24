<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\User;

class AssigneeTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Assignee $assignee
     * @return array
     */
    public function transform(Assignee $assignee)
    {
        $transformer = null;
        if ($assignee->assignee_type === User::class) $transformer = UserSingleTransformer::class;
        return [
            'id' => $assignee->id,
            'assignee_type' => $assignee->assignee_type,
            'assignee_id' => $assignee->assignee_id,
            'assignee_type_name' => $assignee->assignee_type ? (new $assignee->assignee_type)->human_name:null,
            'assignee' => $assignee->assignee ? $assignee->assignee->transform($transformer) : [],
            'object_type' => $assignee->object_type,
            'object_id' => $assignee->object_id,
            'can_read' => $assignee->can_read,
            'can_write' => $assignee->can_write,
            'deleted_at' => (string)$assignee->deleted_at,
            'created_at' => (string)$assignee->created_at,
            'updated_at' => (string)$assignee->updated_at,
        ];
    }
}

