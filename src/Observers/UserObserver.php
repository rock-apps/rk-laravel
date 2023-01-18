<?php

namespace Rockapps\RkLaravel\Observers;

use Rockapps\RkLaravel\Events\ModelBase\ModelCreated;
use Rockapps\RkLaravel\Events\ModelBase\ModelUpdated;
use Rockapps\RkLaravel\Models\User;

class UserObserver
{
    /**
     * @param User $model
     * @return void
     */
    public function updating($model): void
    {
        if (method_exists($model, 'bootUpdating')) {
            $model::bootUpdating($model);
        }
        if(property_exists($model,'updated_by')) {
            $model->updated_by = \Auth::id();
        }
    }

    /**
     * @param User $model
     * @return void
     */
    public function updated($model): void
    {
        if (method_exists($model, 'bootUpdated')) {
            $model::bootUpdated($model);
        }
        if ($model::$SEND_UPDATED_EVENT) {
            event(new ModelUpdated($model));
        }
    }

    /**
     * @param User $model
     * @return void
     */
    public function saving($model): void
    {
        if (method_exists($model, 'bootSaving')) {
            $model::bootSaving($model);
        }
    }

    /**
     * @param User $model
     * @return void
     */
    public function saved($model): void
    {
        if (method_exists($model, 'bootSaved')) {
            $model::bootSaved($model);
        }
    }

    /**
     * @param User $model
     * @return void
     */
    public function creating($model): void
    {
        if (method_exists($model, 'bootCreating')) {
            $model::bootCreating($model);
        }
    }

    /**
     * @param User $model
     * @return void
     */
    public function created($model): void
    {
        if (method_exists($model, 'bootCreated')) {
            $model::bootCreated($model);
        }

        $model->saveConfiguration(config('rk-laravel.configuration.default', []));

        if ($model::$SEND_CREATED_EVENT) {
            event(new ModelCreated($model));
        }
    }


}
