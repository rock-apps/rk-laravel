<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;

trait HasReduxTrait
{
    public Collection $reduxProps;

    public function setReduxProps($model = null, array $values = [])
    {
        if (!isset($this->reduxProps)) {
            $this->reduxProps = collect([]);
        }

        $this->reduxProps['model'] = $model;
        $this->reduxProps->merge($values);

        return $this;
    }


}
