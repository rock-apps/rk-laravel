<?php

namespace Rockapps\RkLaravel\Helpers;


use Illuminate\Support\Str;

class Convertions
{
    /**
     * @param array| $array
     * @return array
     */
    public static function filterNotNull($array): array
    {
        $array = array_map(function ($item) {
            return is_array($item) ? self::filterNotNull($item) : $item;
        }, $array);
        return array_filter($array, function ($item) {
            return $item !== "" && $item !== null && (!is_array($item) || count($item) > 0);
        });
    }

    public static function replaceBetween($str, $needle_start, $needle_end, $replacement)
    {
        if (!Str::contains($str, [$needle_start, $needle_end])) return $str;
        $pos = strpos($str, $needle_start);
        $start = !$pos ? 0 : $pos + strlen($needle_start);

        $pos = strpos($str, $needle_end, $start);
        $end = !$start ? strlen($str) : $pos;


        return substr_replace($str, $replacement, $start, $end - $start);
    }
}
