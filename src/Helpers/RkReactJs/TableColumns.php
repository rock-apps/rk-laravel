<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;

class TableColumns
{

    public Collection $columns;

    public function __construct()
    {
        $this->columns = collect([]);
    }

    public function addColumnString($label, $field, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'string',
            'tooltip' => $tooltip,
        ]);
        return $this;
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
     * @param string $field Campo utilizado para exibição
     * @param string $link Url utilizada para direcionamento do link, conforme rotas do REACT
     * @param null $link_prop Campo do registro que será incluído no link. Se não for passado, será utilizado o campo id Ex: company_id
     * @param null $tooltip Texto da tooltip
     * @return $this
     */
    public function addColumnLink($label, $display_field, $link, $link_prop = null, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $display_field,
            'type' => 'link',
            'link' => $link,
            'link_prop' => $link_prop,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnBool($label, $field, $inverted = false, $tooltip = null): TableColumns
    {

        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'bool',
            'inverted' => $inverted,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnDate($label, $field, $format = 'DD/MM/YY HH:mm:ss', $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'date',
            'format' => $format,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnDocument($label, $field, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'document',
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnNumber($label, $field, $decimals = 2, $prefix = null, $suffix = null, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnPercent($label, $field, $decimals = 2, $prefix = null, $suffix = null, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'percent',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnCurrency($label, $field, $decimals = 2, $prefix = 'R$', $suffix = null, $tooltip = null): TableColumns
    {
        $this->columns->add([
            'label' => $label,
            'field' => $field,
            'type' => 'percent',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function toArray(): array
    {
        return $this->columns->toArray();
    }

}
