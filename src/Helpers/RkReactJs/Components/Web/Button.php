<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Button extends WebComponentBase implements ComponentInterface
{
    public function __construct($field = null)
    {
        parent::__construct($field);
        $this->setCols(24, 24, 4, 4, 1);
    }

    public static function createButtonLink($label, $link, $type = 'primary', $icon = null, $block = true): self
    {
        return (new self())->setType('button_link')
            ->setPropsToComponent([
                'link' => $link,
            ])
            ->customize($label, $type, $icon, $block);
    }

    public function customize($label, $type = 'primary', $icon = null, $block = true)
    {
        return $this->setPropsToComponent([
            'label' => $label,
            'type' => $type,
            'icon' => $icon,
            'block' => $block
        ]);
    }

    public function setStyleIconLink($icon, $style = [], $block = false)
    {
        return $this->setPropsToComponent([
            'label' => '',
            'type' => 'link',
            'icon' => $icon,
            'block' => $block,
            'style' => array_merge(['margin' => 0], $style),
        ]);
    }

    public static function createButtonAction($action, $method, $url, $params, $redux_model, $prop, $label): self
    {
        return (new self())->setType('button_action')
            ->setPropsToComponent([
                'action' => $action,
                'method' => $method,
                'url' => $url,
                'params' => $params,
                'redux_model' => $redux_model,
                'prop' => $prop
            ])
            ->customize($label);
    }

    public static function createButtonOpenModal(string $modal_field, $label): self
    {
        return (new self())->setType('button_open_modal')
            ->setPropsToComponent([
                'label' => $label,
                'modal_field' => $modal_field,
            ])
            ->customize($label);
    }
}
