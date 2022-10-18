<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


trait ComponentHasFormatTypeTrait
{

    public function setFormatTypeNumber($decimals = 2, $prefix = null, $suffix = null, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeHumanNumber($decimals = 2, $prefix = null, $suffix = null, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'human_number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeString($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'string',
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeOrderedList($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'ol',
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeHtml($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'html',
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeUnorderedList($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'ul',
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatTypeTag($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'tag',
            'tooltip' => $tooltip,
        ]);
    }

    /**
     *
     *
     *   'label' => 'Código',
     *           'field' => '_table_id',
     *           'type' => 'link',
     *           'link' => '/products',
     *
     *    'label' => 'Empresa',
     *           'field' => 'company_name',
     *           'type' => 'link',
     *           'link' => '/companies',
     *           'link_prop' => 'company_id',
     *
     * @param string $label Label utilizada
     * @param string $display_field Campo utilizado para exibição
     * @param string $link Url utilizada para direcionamento do link, conforme rotas do REACT
     * @param null $link_prop Campo do registro que será incluído no link. Se não for passado, será utilizado o campo id Ex: company_id
     * @param null $tooltip Texto da tooltip
     * @return $this
     */
    public function setFormatTypeLink($label, $display_field, $link, $link_prop = null, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'label' => $label,
            'field' => $display_field,
            'type' => 'link',
            'link' => $link,
            'link_prop' => $link_prop,
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeBool($inverted = false, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'bool',
            'inverted' => $inverted,
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeDate($format = 'DD/MM/YY HH:mm', $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'date',
            'format' => $format ?? 'DD/MM/YY HH:mm',
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeDocument($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'document',
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeAvatar($size = 50, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'avatar',
            'tooltip' => $tooltip,
            'size' => $size,
        ]);

    }

    public function setFormatTypePhone($showLinks = true, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'phone',
            'tooltip' => $tooltip,
            'showLinks' => $showLinks,
        ]);

    }

    public function setFormatTypeEmail($showLinks = true, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'email',
            'tooltip' => $tooltip,
            'showLinks' => $showLinks,
        ]);

    }

    public function setFormatTypeCNPJ($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'cnpj',
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeCPF($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'cpf',
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeFile($tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'file_config_option',
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypePercent($decimals = 2, $prefix = null, $suffix = null, $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'perc',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);

    }

    public function setFormatTypeCurrency($decimals = 2, $prefix = 'R$ ', $suffix = '', $tooltip = null): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, [
            'type' => 'number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
    }

    public function setFormatPrefix($prefix): self
    {
        return $this->setKeyValue(self::rkReactJsFormatType, array_merge($this->props[self::rkReactJsFormatType],[
            'prefix' => $prefix,
        ]));
    }

}
