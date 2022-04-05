<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class DashboardPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasPagePropsTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_DASHBOARD;
        $this->rules = $rules;
        $this->page = collect([]);
    }

    public function validation(): void
    {
//        if (!isset($this->table))
//            throw new ResourceException('Table não definido');
//
//        if (!$this->formActionUrl)
//            throw new ResourceException('formActionUrl não definido');

    }

}
