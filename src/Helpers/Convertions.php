<?php

namespace Rockapps\RkLaravel\Helpers;


class Convertions
{
    /**
     * @param array| $array
     * @return array
     */
    public static function filterNotNull($array): array
    {
        $array = array_map(function ($item) {
            return is_array($item) ? $this->filterNotNull($item) : $item;
        }, $array);
        return array_filter($array, function ($item) {
            return $item !== "" && $item !== null && (!is_array($item) || count($item) > 0);
        });
    }

}
