<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class ListFormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasTablePageTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_LIST_FORM;
        $this->rules = $rules;
        $this->setFormCard(false);
        $this->setPageHeaderHide(true);
    }

    public function validation(): void
    {
        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if (!isset($this->tableColumns))
            throw new ResourceException('tableColumns não definido');

    }

}
