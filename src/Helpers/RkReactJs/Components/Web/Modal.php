<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasRequestTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Modal extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasRequestTrait;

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

    /**
     * @param array $morph
     * @return $this
     *
     * ->setMorph([['field' => 'purchase_id', 'value' => 'id']]),
     *
     */
    public function setMorph(array $morph)
    {
//        dd($morph);
        foreach ($morph as $item) {
            if (!isset($item['field']) || !isset($item['value'])) {
                throw new ResourceException('O array de morph precisa conter os campos field e value');
            }
        }

        $this->setKeyValue(self::morph, $morph);
        return $this;
    }
}
