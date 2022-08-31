<?php

namespace Rockapps\RkLaravel\Traits;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\ModelBase;

trait CheckAssigneeAccess
{
    public function canRead($object, $throw_exception = true): bool
    {
        $message = 'Você não possui acesso a esta informação';

        if (method_exists($object, 'canRead')) {
            $check = $object->canRead($this, $throw_exception);
            if ($check) return true;
        }

        /** @var HasAssignees $object */
        $check = $object->assignees()
            ->where('object_type', get_class($object))
            ->where('object_id', $object->id)
            ->where('assignee_type', get_class($this))
            ->where('assignee_id', $this->id)
            ->where('can_read', true)
            ->first();
        if ($throw_exception && !$check) throw new ResourceException($message);

        return (bool)$check;
    }

    public function canWrite($object, $throw_exception = true): bool
    {
        $message = 'Você não possui acesso a esta informação';

        if (method_exists($object, 'canWrite')) {
            $check = $object->canWrite($this, $throw_exception);
            if ($check) return true;
        }

        /** @var HasAssignees $object */
        $check = $object->assignees()
            ->where('object_type', get_class($object))
            ->where('object_id', $object->id)
            ->where('assignee_type', get_class($this))
            ->where('assignee_id', $this->id)
            ->where('can_read', true)
            ->first();
        if ($throw_exception && !$check) throw new ResourceException($message);

        return (bool)$check;
    }

    /**
     * @param ModelBase $model
     * @param bool $can_read
     * @param $can_edit
     * @return Assignee
     */
    public function addAssignee($model, bool $can_read = true, $can_edit = true): Assignee
    {
        return Assignee::create([
            'assignee_type' => get_class($model),
            'assignee_id' => $model->id,
            'object_type' => get_class($this),
            'object_id' => $this->id,
            'can_read' => $can_read,
            'can_write' => $can_edit,
        ]);
    }
}
