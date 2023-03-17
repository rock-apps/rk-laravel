<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFilter;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class ListCustomObject extends WebComponentBase
{
    use ComponentHasTooltip;
    use ComponentHasFilter;

    public array $objects = [];

    public static function create($field, $url = null): self
    {
        return (new self($field))
            ->setType('list_custom_object')
            ->setKeyValue(self::rkReactJsUrl, $url);
    }

    public function addObject($model_type, $model_name, array $components, $icon = null, $badge = null,Filter $filter = null): self
    {
        $list = [];
        foreach ($components as $component) {
            if (!($component instanceof ComponentBase)) {
                throw new ResourceException('O componente precisa ser um BaseComponent');
            }
            $list[] = $component->exportToReact();
        }
        $this->objects[] = [
            'modelType' => $model_type,
            'modelName' => $model_name,
            'icon' => $icon,
            'badge' => $badge,
            'childComponent' => $list,
            'filter' => $filter ? $filter->exportToReact() : null
        ];

        return $this->setPropsToComponent(['objects' => $this->objects]);
    }

}
