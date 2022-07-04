<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormula;

class Statistic extends WebComponentBase
{
    use ComponentHasFormatTypeTrait;
    use ComponentHasFormula;

    public const VALUE_STYLE = [];

    public static function create($field, $content, $title, $props = [], array $value_style = self::VALUE_STYLE): self
    {
        return (new self($field))
            ->setType('statistic')
            ->setPropsToComponent(
                array_merge([
//                'decimalSeparator' => '',
//                'formatter' => '',
//                'groupSeparator' => '',
//                'loading' => '',
//                'precision' => '',
                    'prefix' => '',
                    'suffix' => '',
                    'title' => $title,
                    'content' => $content,
                    'valueStyle' => $value_style ?: self::VALUE_STYLE,
                ], $props)
            );
    }

    public function setSuccess()
    {
        $props = $this->props->get(self::propsToComponent, []);
        $props['valueStyle'] = array_merge($props['valueStyle'], ['color' => 'green']);
        return $this->setPropsToComponent($props);
    }

    public function setDanger()
    {
        $props = $this->props->get(self::propsToComponent, []);
        $props['valueStyle'] = array_merge($props['valueStyle'], ['color' => 'red']);
        return $this->setPropsToComponent($props);
    }

}
