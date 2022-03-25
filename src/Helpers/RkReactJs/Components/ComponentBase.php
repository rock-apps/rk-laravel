<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormData;

class ComponentBase
{
    const propsToComponent = 'propsToComponent';
    const rkReactJsShowIf = 'rkReactJsShowIf';
    const rkReactJsHideIf = 'rkReactJsHideIf';

    public Collection $props;
    public string $field;
    public string $type;

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }



}
