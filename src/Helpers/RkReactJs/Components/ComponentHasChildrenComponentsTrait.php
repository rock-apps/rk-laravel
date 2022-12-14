<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


trait ComponentHasChildrenComponentsTrait
{

    public function setChildComponents(array $components = []): self
    {
//        foreach ($components as $component) {
//            $class = get_class($component);
//            if ($component instanceof ComponentBase)
//                throw new ResourceException("O objeto $class não é um ComponentBase::class. Método setChildComponents.");
//        }

        return $this->setKeyValue(self::childComponents, collect($components));
    }

}
