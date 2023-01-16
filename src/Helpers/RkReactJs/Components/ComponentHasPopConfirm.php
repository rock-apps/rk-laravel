<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

trait ComponentHasPopConfirm
{
    public function setPopConfirm($title = 'Tem certeza?', $okText = 'Sim', $cancelText = 'Não', $props = []): self
    {
        return $this->setPropsToComponent([
            'popconfirm' => array_merge([
                'title' => $title,
                'okText' => $okText,
                'cancelText' => $cancelText,
            ], $props)
        ]);
    }
}
