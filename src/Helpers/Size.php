<?php

namespace Rockapps\RkLaravel\Helpers;

use Sentry\Severity;
use Sentry\State\Hub;
use Sentry\State\Scope;

class Size
{
    public static function formatBytes(float $size = 0, $precision = 2)
    {
        $base = log($size, 1024);
        $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');

        return round(pow(1024, $base - floor($base)), $precision) .' '. $suffixes[floor($base)];
    }}
