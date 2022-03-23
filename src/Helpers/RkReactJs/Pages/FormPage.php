<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_FORM;
        $this->rules = $rules;
    }

    public function validation(): void
    {
        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

    }

}
