<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class ComponentBase
{
    const propsToComponent = 'propsToComponent';
    const rkReactJsShowIf = 'rkReactJsShowIf';
    const rkReactJsHideIf = 'rkReactJsHideIf';
    const TYPES = [];
    public Collection $props;
    public string $field;
    public string $type;

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public function setType($type)
    {
        if (!in_array($type, self::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }
        $this->type = $type;
        return $this;
    }

    public function setField(string $field = '')
    {
        $this->field = $field;
        return $this;
    }

}
