<?php

namespace Rockapps\RkLaravel\Helpers;

class Format
{
    public static function currency(?float $value = 0, $prefix = 'R$', $decimals = 2): string
    {
        if(!$value) $value=0;
        return $prefix . self::number($value, $decimals);
    }

    public static function number(?float $value=0, $decimals = 2): string
    {
        if(!$value) $value=0;
        return number_format($value, $decimals, ',', '.');
    }
}
