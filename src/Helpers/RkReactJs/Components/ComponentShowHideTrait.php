<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

trait ComponentShowHideTrait
{

    public function setShowIf($conditional_value, array $values): self
    {
        return $this->setKeyValue(self::rkReactJsShowIf, ['field' => $conditional_value, 'value' => $values]);
    }

    public function setShowIfStore($conditional_value, array $values, string $storeField): self
    {
        return $this->setKeyValue(self::rkReactJsShowIf, ['field' => $conditional_value, 'value' => $values])
            ->setKeyValue(self::rkStoreOnField, $storeField);
    }

    public function setHideIf($conditional_value, array $values): self
    {
        return $this->setKeyValue(self::rkReactJsHideIf, ['field' => $conditional_value, 'value' => $values]);
    }

}
