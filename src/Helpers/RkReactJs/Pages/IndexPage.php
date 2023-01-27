<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class IndexPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasTablePageTrait;
    use HasComponentsExpandablePageTrait;
    use HasComponentsSummaryPageTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_INDEX;
        $this->rules = $rules;
        $this->setFormCard(true,['size'=>'small']);
    }

    public function validation(): void
    {
        if (!isset($this->table))
            throw new ResourceException('Table não definido');

        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');
    }

}
