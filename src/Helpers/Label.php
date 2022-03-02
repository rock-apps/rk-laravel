<?php

namespace Rockapps\RkLaravel\Helpers;

use Sentry\Severity;
use Sentry\State\Hub;
use Sentry\State\Scope;

class Label
{
    public static function build($key, $label, $frontColor = '#000', $backColor = '#fff', $icon = null, $iconFamily = 'FontAwesome'): array
    {
        return [
            'key' => $key,
            'state' => $key,
            'label' => $label,
            'front_color' => $frontColor,
            'back_color' => $backColor,
            'icon' => $icon,
            'icon_family' => $iconFamily,
        ];
    }
}
