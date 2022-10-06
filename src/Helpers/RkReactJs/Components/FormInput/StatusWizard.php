<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class StatusWizard extends FormInputBase
{
    public array $summary = [];

    /**
     * @param $field
     * @param $url_action
     * @param $model string O model que será atualizado após o retorno da request. Sem isso, o botão não é tingido.
     * @return static
     */
    public static function create($field, $url_action,$model): self
    {
        return (new self($field))->setType('status_wizard')
            ->setKeyValue(self::rkReactJsUrlAction, $url_action)
            ->setKeyValue(self::rkReactJsModelKey, $model)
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
