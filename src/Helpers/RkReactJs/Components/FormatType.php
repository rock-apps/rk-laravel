<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

class FormatType
{

    public static function buildFormatTypeNumeric($type, $decimals = 2, $prefix = null, $suffix = null)
    {
        return [
            'type' => $type,
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
        ];
    }

    public static function buildFormatTypeDate($type, $format = null, $prefix = null, $suffix = null)
    {
        return [
            'type' => $type,
            'format' => $format ?? 'DD/MM/YY HH:mm',
            'prefix' => $prefix,
            'suffix' => $suffix,
        ];
    }
}
