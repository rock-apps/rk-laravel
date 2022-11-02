<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Models\User;

trait HasAssignees
{
    public function assignees(): MorphMany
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
            ->where('assignee_type', get_class($model))
            ->where('assignee_id', $model->id)
            ->where('object_type', get_class($this))
            ->where('object_id', $this->id)
            ->first();
    }


    /**
     *
     * $model = $this->syncAssignees($request->get('assignees_users', []), $kanban, Kanban::class);
     *
     * @param array $props
     * @param null $class
     * @return HasAssignees
     * @noinspection ReturnTypeCanBeDeclaredInspection
     */
    public function syncAssignees($props, $class = null)
    {
        if (!$props) {
            return $this;
        }

        $this->assignees()->delete();

        foreach ($props as $prop) {
            if ($prop instanceof Model) {
                $id = $prop->id;
                $class = get_class($prop);
            } elseif (is_array($prop)) {
                $id = $prop['id'];
            } else {
                // String ou Int
                $id = $prop;
            }

            if (!$class) {
                // Verifica se a variável foi enviada
                throw new ResourceException('É necessário passar a classe do assignee_type');
            }

            Assignee::create([
                'assignee_type' => $class,
                'assignee_id' => $id,
                'object_type' => get_class($this),
                'object_id' => $this->id,
            ]);
        }

        $this->refresh();

        return $this;
    }
}
