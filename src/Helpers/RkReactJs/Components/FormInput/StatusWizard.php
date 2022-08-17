<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class StatusWizard extends FormInputBase implements ComponentInterface
{
    public array $summary = [];

    public static function create($field, $url_action): self
    {
        return (new self($field))->setType('status_wizard')
            ->setKeyValue(self::rkReactJsUrlAction, $url_action)
            ->setColsFullWidth();
    }

    public function setPropsToButton($array): self
    {
        return $this->setPropsToComponent(['button' => $array]);
    }

    public function setPropsToContainer($array): self
    {
        return $this->setPropsToComponent(['container' => $array]);
    }

    public function setPropsToDivider($array): self
    {
        return $this->setPropsToComponent(['divider' => $array]);
    }

}
