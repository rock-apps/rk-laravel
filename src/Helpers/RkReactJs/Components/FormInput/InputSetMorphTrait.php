<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;


use Rockapps\RkLaravel\Exceptions\ResourceException;

trait InputSetMorphTrait {


    /**
     *
     *
     * ['field' => 'relate_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'relate_id', 'value' => 'id'],
     * ['field' => 'related_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'related_id', 'value' => 'id'],
     *
     *
     * @param array $morph
     * @return $this
     */
    public function setMorph(array $morph): self
    {
        foreach ($morph as $item) {
            if (!isset($item['field']) || !isset($item['value'])) {
                throw new ResourceException('O array de morph precisa conter os campos field e value');
            }
        }
        return $this->setKeyValue(self::rkReactJsMorphValues, $morph);
    }


}
