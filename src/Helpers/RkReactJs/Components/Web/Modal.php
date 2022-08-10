<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasMorph;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasRequestTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Modal extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasRequestTrait;
    use ComponentHasMorph;

    const DEFAULT_PROPS = [
        'okText' => 'OK',
        'cancelText' => 'Fechar',
        'method' => 'info'
    ];

    public static function create(array $children, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('modal')
            ->setPropsToComponent(array_merge(self::DEFAULT_PROPS, $props));
    }

    public static function createRequest(string $request, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setRequest($request)
            ->setType('modal_page')
            ->setPropsToComponent(array_merge(self::DEFAULT_PROPS, $props));
    }

}
