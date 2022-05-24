<?php

namespace Rockapps\RkLaravel\Traits;

use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Models\ModelBase;

trait HasAssignees
{
    public function assignees()
    {
        return $this->morphMany(Assignee::class, 'object');
    }

    /**
     * @param ModelBase|User $model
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

    /**
     * @param ModelBase|User $model
     * @return Assignee
     */
    public function getAssignee($model): ?Assignee
    {
        return Assignee::query()
            ->where('assignee_type' , get_class($model))
            ->where('assignee_id' , $model->id)
            ->where('object_type' , get_class($this))
            ->where('object_id' , $this->id)
            ->first();
    }

}
