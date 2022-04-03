<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentColsTrait
{

    public function setCols($xs = 24, $sm = 24, $md = 12, $lg = 8, $order = 1): self
    {
        return $this->setKeyValue(self::cols, ['xs' => $xs, 'sm' => $sm, 'md' => $md, 'lg' => $lg, 'order' => $order]);
    }

    public function setColsExtraSmall($order = 1): self
    {
        return $this->setCols(24, 24, 4, 4, $order);
    }

    public function setColsFullWidth($order = 1): self
    {
        return $this->setCols(24, 24, 24, 24, $order);
    }

    public function setColsTiny($order = 1): self
    {
        return $this->setCols(24, 24, 3, 3, $order);
    }

    public function setColsNano($order = 1): self
    {
        return $this->setCols(24, 24, 2, 2, $order);
    }

    public function setColsLarge($order = 1): self
    {
        return $this->setCols(24, 24, 20, 20, $order);
    }

    public function setColsMediumLarge($order = 1): self
    {
        return $this->setCols(24, 24, 16, 16, $order);
    }
    public function setColsMediumLarge18($order = 1): self
    {
        return $this->setCols(24, 24, 18, 18, $order);
    }

    public function setColsMedium($order = 1): self
    {
        return $this->setCols(24, 24, 12, 12, $order);
    }

    public function setColsMediumSmall($order = 1): self
    {
        return $this->setCols(6, 6, 10, 10, $order);
    }

    public function setColsSmall($order = 1): self
    {
        return $this->setCols(24, 24, 6, 6, $order);
    }

    public function setOrder($value): self
    {
        return $this->setKeyValue(self::order, $value);
    }

}
