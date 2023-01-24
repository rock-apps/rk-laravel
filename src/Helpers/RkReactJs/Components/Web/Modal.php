<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFixParams;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasMorph;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasRequestTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Modal extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasRequestTrait;
    use ComponentHasMorph;
    use ComponentHasFixParams;

    public const DEFAULT_PROPS = [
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

    public static function createRequestPostModel(
        string $request,
        $field,
        array $fix_params = [],
        array $props = []
    ): self {
        return self::createRequest(
            $request,
            array_merge([
                'title' => null,
                'footer' => false,
                'width' => 800
            ], $props),
            $field
        )
            ->dontInitializeValues(true)
            ->setFixParams(
                array_merge([
//                'purchase_id' => $purchase->id ?? null,
                    'modal_name' => $field,
                    'submit_method' => 'POST'
                ], $fix_params)
            );
    }

    public static function createRequestPutModel(
        string $request,
        $field,
        array $fix_params = [],
        array $props = []
    ): self {
        return self::createRequest(
            $request,
            array_merge([
                'title' => null,
                'footer' => false,
                'width' => 800
            ], $props),
            $field
        )
            ->dontInitializeValues(false)
            ->setFixParams(
                array_merge([
//                'purchase_id' => $purchase->id ?? null,
                    'modal_name' => $field,
                    'submit_method' => 'PUT'
                ], $fix_params)
            );
    }

    /**
     * Em casos onde o modal não precisa receber os dados da página atual
     * Ex: Modal de comentário, modal de mídias, etc
     *
     * @param bool $value
     * @return $this
     */
    public function dontInitializeValues(bool $value = true): self
    {
        return $this->setKeyValue(self::rkReactDontInitializeValues, $value);
    }

    public static function createRequest(string $request, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setRequest($request)
            ->setType('modal_page')
            ->setPropsToComponent(array_merge(self::DEFAULT_PROPS, $props));
    }

}
