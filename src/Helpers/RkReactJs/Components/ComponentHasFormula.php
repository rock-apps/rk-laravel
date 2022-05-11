<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Helpers\RkReactJs\Extra\Formula\Formula;

trait ComponentHasFormula
{
    public function setFormula(Formula $formula): self
    {
        return $this->setKeyValue(self::rkReactJsFormula, [$formula->export()]);
    }

    public function setFormulas(array $formulas): self
    {
        $data = [];
        foreach ($formulas as $formula) {
            /** @var Formula $formula */
            $data[] = $formula->export();
        }
        return $this->setKeyValue(self::rkReactJsFormula, $data);
    }
}
