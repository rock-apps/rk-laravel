<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Constants\Colors;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasMorph;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasOnSubmit;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasPopConfirm;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Button extends WebComponentBase
{
    use ComponentHasMorph;
    use ComponentHasTooltip;
    use ComponentHasOnSubmit;
    use ComponentHasPopConfirm;

    public function __construct($field = null)
    {
        parent::__construct($field);
        $this->setCols(24, 24, 4, 4);
    }

    public static function createButtonLink($label, $link, $type = 'primary', $icon = null, $block = true): self
    {
        return (new self())->setType('button_link')
            ->setPropsToComponent([
                'link' => $link,
            ])
            ->customize($label, $type, $icon, $block);
    }

    public static function createButtonLinkProp(
        $field,
        $link,
        $link_prop,
        $type = 'primary',
        $icon = null,
        $block = true
    ): self {
        return (new self($field))->setType('button_link')
            ->setPropsToComponent([
                'link' => $link,
                'link_prop' => $link_prop,
//                'padding' => '0',
//                'whiteSpace'=> "normal",
//                'height'=>'auto',
//                'line-height'=>'20px',
//                'text-align'=>'left',
            ])
            ->customize($field, $type, $icon, $block);
    }

    public function customize($label, $type = 'primary', $icon = null, $block = true):self
    {
        return $this->setPropsToComponent([
            'label' => $label,
            'type' => $type,
            'icon' => $icon,
            'block' => $block
        ]);
    }

    public function setBlock($block = true):self
    {
        return $this->setPropsToComponent([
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

    public static function createButtonAction(string $url, string $method, string $label = null, array $params = [], string $redux_model = null): self
    {
        if(!in_array($method,['GET','POST','PUT','DELETE'])) throw new ResourceException('Método inválido');

        return (new self())->setType('button_action')
            ->setPropsToComponent([
                'method' => $method,
                'url' => $url,
                'fixParams' => $params,
                'model' => $redux_model,
            ])
            ->customize($label);
    }


    /**
     * @param string $url Rota de exclusão do objeto
     * @param string $link Link de destino para onde o usuário será redirecionado após a exclusão
     * @param string $label
     * @param string $suffix
     * @return static
     */
    public static function createButtonActionDelete(string $url, string $link = '/', string $label = 'Excluir', string $suffix = '/::id'): self
    {
        return (new self())->setType('button_action')
            ->setPropsToComponent([
                'method' => 'DELETE',
                'url' => $url.$suffix,
                'link' => $link,
            ])
            ->customize($label,'link','trash',false)
            ->setComponentStyle([
                'color'=>Colors::RED_300
            ]);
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

    public static function createDropdown(string $label = null, array $children = []): self
    {
        return (new self())->setType('dropdown')
            ->setPropsToComponent([

                'menus' => $children
            ])
            ->customize($label);
    }
}
