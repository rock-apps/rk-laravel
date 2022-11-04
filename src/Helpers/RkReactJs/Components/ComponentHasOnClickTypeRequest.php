<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


trait ComponentHasOnClickTypeRequest
{

    public array $on_click_request = [];


    public function addOnClickRequestModal($model_type, $modal_field ): self
    {
        $this->on_click_request[] = [
            'model_type' => $model_type,
            'modal_field' => $modal_field,
            'action' => 'modal',
        ];

        return $this->setPropsToComponent(['on_click_request' => $this->on_click_request]);
    }

    public function addOnClickRequestRedirect($model_type, $link, $link_prop = 'id'): self
    {
        $this->on_click_request[] = [
            'model_type' => $model_type,
            'action' => 'redirect',
            'link' => $link,
            'link_prop' => $link_prop,
        ];

        return $this->setPropsToComponent(['on_click_request' => $this->on_click_request]);
    }


}
