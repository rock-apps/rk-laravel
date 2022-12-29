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

        $components_aux = [];
        foreach ($components as $element) {
            if(is_array($element)) {
                foreach ($element as $item) {
                /** @var ComponentBase $item */

                    if(is_array($item)) {
                        foreach ($item as $item_child) {
                            /** @var ComponentBase $item_child */
                            $components_aux[$item_child->field] = $item_child;
                        }
                    }else{
                        $components_aux[$item->field] = $item;

                    }
                }
            }else{
                $components_aux[$element->field] = $element;
            }
        }

        return $this->setKeyValue(self::childComponents, collect($components_aux));
    }

}
