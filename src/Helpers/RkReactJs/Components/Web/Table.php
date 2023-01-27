<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasOnClick;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasStyleCondition;

class Table extends WebComponentBase
{
    use ComponentHasOnClick;
    use ComponentHasStyleCondition;

    public const DEFAULT_PROPS = [
        'style' => ['border' => '1px solid #e8e8e8', 'borderRadius' => '6px'],
        'sorter' => true,
        'showSorterTooltip' => false
    ];
    public const DEFAULT_PROPS_SMALL = [
        'style' => ['border' => '1px solid #e8e8e8', 'borderRadius' => '6px'],
        'sorter' => true,
        'showSorterTooltip' => false,
        'size' => 'small'
    ];
    public const DEFAULT_PROPS_IN_CARD = [
        'pagination' => false,
        'showHeader' => true,
        'bordered' => false,
        'sorter' => false,
        'size' => 'small'
    ];
    public const LIST_FORM_PROPS = [
        'style' => [
            'border' => '0px solid #e8e8e8',
//            'margin' => '-24px',
        ],
        'sorter' => true,
        'showSorterTooltip' => false
    ];
    public Collection $columns;
    public Collection $actions;
    public array $tableProps = [];

    public function __construct(array $props = self::DEFAULT_PROPS_SMALL, $field = '')
    {
        parent::__construct($field);
        $this->columns = collect([]);
        $this->actions = collect([]);
        $this->setType('table');

        if (!isset($props['sorter'])) {
            $props['sorter'] = true;
        }

        $this->tableProps = $props;
        $this->setPropsToComponent($props);
    }

    public static function createListFormTable(array $props = self::LIST_FORM_PROPS, $field = ''): Table
    {
        $table = new self($props, $field);
        $table->columns = collect([]);
        $table->setType('table');
        $table->setPropsToComponent($props);
        return $table;
    }

    public static function create(array $props = self::DEFAULT_PROPS_SMALL, $field = ''): Table
    {
        return (new self($props, $field));
    }

    /**
     * @param array $actions
     * @param string $rows_prop Define a propriedade das rows selecionadas que será enviada
     * @param string $request_key Define a propriedade onde as informações serão enviadas na request
     * @return $this
     */
    public function setActions(array $actions = [], $rows_prop = 'id', $request_key = 'ids'): self
    {
        foreach ($actions as $action) {
            /** @var Button $action */
//            if($action->type !== 'button_action') {
//                throw new ResourceException('Não é permitido utilizar outro componente')
//            }

            if (!$action->props->get('selectedRowsProp')) {
                $action->setPropsToComponent(['selectedRowsProp' => $rows_prop]);
            }

            if (!$action->props->get('selectedRowsKey')) {
                $action->setPropsToComponent(['selectedRowsKey' => $request_key]);
            }
            $this->actions->add($action);
        }


        return $this;
    }

    public function addColumnString($label, $field, $width = null, $tooltip = null, $props = []): self
    {
        $this->addColumn(
            array_merge([
                'label' => $label,
                'field' => $field,
                'type' => 'string',
                'width' => $width,
                'tooltip' => $tooltip,
            ], $props)
        );
        return $this;
    }

    private function addColumn($data): self
    {
        if (!isset($data['sorter'])) {
            $data['sorter'] = $this->tableProps['sorter'];
        }
        $this->columns->add($data);
        return $this;
    }

    public function setShowHeader(bool $bool = true): self
    {
        return $this->setPropsToComponent(['showHeader' => $bool]);
    }

    public function setSorter(bool $bool = true): self
    {
        return $this->setPropsToComponent(['sorter' => $bool]);
    }

    public function setBordered(bool $bool = true): self
    {
        return $this->setPropsToComponent(['bordered' => $bool]);
    }

    public function setSize($size = 'small'): self
    {
        return $this->setPropsToComponent(['size' => $size]);
    }

    public function setPagination(bool $bool = true): self
    {
        return $this->setPropsToComponent(['pagination' => $bool]);
    }

    public function setReduxModel($redux_model): self
    {
        return $this->setKeyValue(self::rkReactJsTableReduxModel, $redux_model);
    }

    public function setDraggable($object, $url = 'helpers/change-sequence', $field = 'sequence'): self
    {
        return $this->setPropsToComponent([
            'sorter' => false,
            'draggable' => [
                'rowKey' => $field,
                'object' => $object,
                'url' => $url
            ]
        ]);
    }

    public function addColumnHtml($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'html',
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnTag($label, $field, $width = null, $tooltip = null, $align = 'center'): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'tag',
            'width' => $width,
            'tooltip' => $tooltip,
            'align' => $align ?? 'center',
        ]);
        return $this;
    }

    public function addColumnTagMultiple($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'tag_multiple',
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnTagState($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'tag_state',
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnCustom($label, array $components, $width = null, $tooltip = null): self
    {
        $components_aux = [];
        foreach ($components as $element) {
            if (is_array($element)) {
                foreach ($element as $item) {
                    /** @var ComponentBase $item */

                    if (is_array($item)) {
                        foreach ($item as $item_child) {
                            /** @var ComponentBase $item_child */
                            $components_aux[$item_child->field] = $item_child->exportToReact();
                        }
                    } else {
                        $components_aux[$item->field] = $item->exportToReact();
                    }
                }
            } else {
                $components_aux[$element->field] = $element->exportToReact();
            }
        }

        $this->addColumn([
            'field'=>'random',
            'label' => $label,
            'children' => $components_aux,
            'type' => 'custom',
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }


    public function addColumnProgress($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'progress',
            'width' => $width,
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
     * @param string $display_field Campo utilizado para exibição
     * @param string $link Url utilizada para direcionamento do link, conforme rotas do REACT
     * @param null $link_prop Campo do registro que será incluído no link. Se não for passado, será utilizado o campo id Ex: company_id
     * @param null $tooltip Texto da tooltip
     * @return $this
     */
    public function addColumnLink(
        $label,
        $display_field,
        $link,
        $link_prop = null,
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $display_field,
            'type' => 'link',
            'link' => $link,
            'link_prop' => $link_prop,
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnBool($label, $field, $inverted = false, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'bool',
            'inverted' => $inverted,
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addActionButtons(bool $delete, bool $edit): self
    {
        return $this->setKeyValue(self::rkReactJsTableActionButtons, [
            'actionDelete' => $delete,
            'actionEdit' => $edit,
        ]);
    }

    public function addColumnDate($label, $field, $format = 'DD/MM/YY HH:mm', $width = null, $tooltip = null,$align = 'center'): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'date',
            'format' => $format ?? 'DD/MM/YY HH:mm',
            'tooltip' => $tooltip,
            'width' => $width,
            'align' => $align,
        ]);
        return $this;
    }

    public function addColumnDocument($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'document',
            'tooltip' => $tooltip,
            'width' => $width,
        ]);
        return $this;
    }


    public function addColumnAvatar(
        $label,
        $field,
        $size = 50,
        $width = null,
        $tooltip = null,
        $field_tooltip = null,
        $align = 'center'
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'avatar',
            'tooltip' => $tooltip,
            'width' => $width,
            'size' => $size,
            'field_tooltip' => $field_tooltip, // Este campo cria a tooltip do avatar com uma propriedade específica
            'align' => $align ?? 'center'
        ]);
        return $this;
    }

    public function addColumnPhone($label, $field, $showLinks = true, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'phone',
            'tooltip' => $tooltip,
            'showLinks' => $showLinks,
            'width' => $width,
        ]);
        return $this;
    }

    public function addColumnEmail($label, $field, $showLinks = true, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'email',
            'tooltip' => $tooltip,
            'showLinks' => $showLinks,
            'width' => $width,
        ]);
        return $this;
    }

    public function addColumnCNPJ($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'cnpj',
            'tooltip' => $tooltip,
            'width' => $width,
        ]);
        return $this;
    }

    public function addColumnCPF($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'cpf',
            'tooltip' => $tooltip,
            'width' => $width,
        ]);
        return $this;
    }

    public function addColumnFile($label, $field, $width = null, $tooltip = null): self
    {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'file_config_option',
            'tooltip' => $tooltip,
            'width' => $width,
        ]);
        return $this;
    }

    public function addColumnNumber(
        $label,
        $field,
        $decimals = 2,
        $prefix = null,
        $suffix = null,
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'width' => $width,
            'tooltip' => $tooltip,
            'align' => 'right',
        ]);
        return $this;
    }

    public function addColumnHumanNumber(
        $label,
        $field,
        $decimals = 2,
        $prefix = null,
        $suffix = null,
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'human_number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'width' => $width,
            'tooltip' => $tooltip,
            'align' => 'right',
        ]);
        return $this;
    }

    public function addColumnPercent(
        $label,
        $field,
        $decimals = 2,
        $prefix = null,
        $suffix = null,
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'perc',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'width' => $width,
            'tooltip' => $tooltip,
            'align' => 'right',
        ]);
        return $this;
    }

    public function addColumnButtons($label, $field, $buttons = [], $width = null, $tooltip = null): self
    {
//        foreach ($buttons as $button) {
//            if(!(instan))
//        }
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'buttons' => collect($buttons)->map(function (Button $button) {
                return $button->exportToReact();
            }),
            'type' => 'buttons',
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addColumnCurrency(
        $label,
        $field,
        $decimals = 2,
        $prefix = 'R$ ',
        $suffix = '',
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $field,
            'type' => 'number',
            'decimals' => $decimals,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'width' => $width,
            'tooltip' => $tooltip,
            'align' => 'right',
        ]);
        return $this;
    }

    public function addColumnLinkExternal(
        $label,
        $display_field,
        $link_prop,
        $width = null,
        $tooltip = null
    ): self {
        $this->addColumn([
            'label' => $label,
            'field' => $display_field,
            'type' => 'link',
            'link' => '',
            'link_prop' => $link_prop,
            'width' => $width,
            'tooltip' => $tooltip,
        ]);
        return $this;
    }

    public function addStyleConditionCol($field, $operator, $type, $value = null, array $style = []): self
    {
        return $this->addStyleCondition($field, $operator, $type, $value, $style, [
            'element' => 'col'
        ]);
    }

    public function addStyleConditionRow($field, $operator, $type, $value = null, array $style = []): self
    {
        return $this->addStyleCondition($field, $operator, $type, $value, $style, [
            'element' => 'row'
        ]);
    }
}
