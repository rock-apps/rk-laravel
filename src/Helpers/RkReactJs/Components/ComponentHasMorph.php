<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentHasMorph
{
    /**
     * @param array $morph
     * @return $this
     *
     * ->setMorph([['field' => 'purchase_id', 'value' => 'id']]),
     *
     */
    public function setMorph(array $morph)
    {
        foreach ($morph as $item) {
            if (!isset($item['field']) || !isset($item['value'])) {
                throw new ResourceException('O array de morph precisa conter os campos field e value');
            }
        }

        $this->setKeyValue(self::morph, $morph);
        return $this;
    }
}
