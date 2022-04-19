<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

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
                'label' => $label,
                'type' => $type,
                'link' => $link,
                'icon' => $icon,
                'block' => $block
            ]);
    }

    public static function createButtonAction($label, $link, $type = 'primary', $icon = null, $block = true): self
    {
//        Button::createButtonAction('ACTION', 'GET', '/users', ['a' => true], 'redux_model', 'id')
        return (new self())->setType('button_action')
            ->setPropsToComponent([
                'label' => $label,
                'type' => $type,
                'link' => $link,
                'icon' => $icon,
                'block' => $block
            ]);
    }
    public static function createButtonOpenModal(string $modal_field,$label, $type = 'primary', $icon = null, $block = true): self
    {
//        Button::createButtonAction('ACTION', 'GET', '/users', ['a' => true], 'redux_model', 'id')
        return (new self())->setType('button_open_modal')
            ->setPropsToComponent([
                'label' => $label,
                'type' => $type,
                'modal_field' => $modal_field,
                'icon' => $icon,
                'block' => $block
            ]);
    }
}
