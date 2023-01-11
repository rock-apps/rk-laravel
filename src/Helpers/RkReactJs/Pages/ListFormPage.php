<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class ListFormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasTablePageTrait;
    use HasModalsPageTrait;
    use HasFilterPageTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_LIST_FORM;
        $this->rules = $rules;
        $this->setFormCard(false);
    }

    public function validation(): void
    {
        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if (!isset($this->table))
            throw new ResourceException('Table não definido');

    }

}
