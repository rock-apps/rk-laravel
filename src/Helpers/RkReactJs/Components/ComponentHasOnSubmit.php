<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;

trait ComponentHasOnSubmit
{
    public function setOnSubmitDoNothing(): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_DO_NOTHING,
        ]);
    }

    public function setOnSubmitGoTo($url): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_GO_TO,
            'onSubmitGoTo' => $url,
        ]);
    }

    public function setOnSubmitCloseModal(string $modal_field): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_CLOSE_MODAL,
            'modalField' => $modal_field,
        ]);
    }

    public function setOnSubmitRefreshRoute(): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_REFRESH_ROUTE,
        ]);
    }

    public function setOnSubmitRefreshWithKey(string $url, string $keyParams = 'id'): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => [$keyParams],
        ]);
    }

    public function setOnSubmitRefreshWithKeyMultiple(string $url, array $keyParams): self
    {
        return $this->setPropsToComponent([
            'onSubmit' => FormPage::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => $keyParams,
        ]);
    }

}
