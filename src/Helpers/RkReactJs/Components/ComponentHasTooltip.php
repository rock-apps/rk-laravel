<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

trait ComponentHasTooltip
{
    /**
     * Exibe uma tooltip. Caso o field não exista no objeto, faz o render do conteúdo como texto
     *
     * @param string $field
     * @param string $prefix
     * @param string $suffix
     * @return Web\Avatar|Web\Icon
     */
    public function setTooltip(string $field, $prefix = '', $suffix = '')
    {
        return $this->setPropsToComponent([
            'tooltip' => $field,
            'tooltip_prefix' => $prefix,
            'tooltip_suffix' => $suffix,
        ]);
    }
}
