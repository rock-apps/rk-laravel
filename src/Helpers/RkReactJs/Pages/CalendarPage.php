<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class CalendarPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;

    public function __construct(array $rules)
    {
        $this->main_component = self::MAIN_COMP_CALENDAR;
        $this->rules = $rules;
    }

    public function validation(): void
    {
        if (!isset($this->tableColumns))
            throw new ResourceException('tableColumns não definido');

        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

    }

}
