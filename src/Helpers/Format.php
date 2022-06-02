<?php

namespace Rockapps\RkLaravel\Helpers;

class Format
{
    public static function currency(float $value, $prefix = 'R$', $decimals = 2): string
    {
        return $prefix . self::number($value, $decimals);
    }

    public static function number(float $value, $decimals = 2): string
    {
        return number_format($value, $decimals, ',', '.');
    }
}
