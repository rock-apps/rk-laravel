<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


trait ComponentHasOnClickTypeRequest
{

    public array $on_click_request = [];

    public function addObject($model_type, $action, $request): self
    {
        $this->on_click_request[] = [
            'modelType' => $model_type,
            'action' => $action,
            'request' => $request,
        ];

        return $this->setPropsToComponent(['on_click_request' => $this->on_click_request]);
    }

}
