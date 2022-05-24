<?php

namespace Rockapps\RkLaravel\Api\Team;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\HelpersForms\Selects;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Team;

/**
 * @bodyParam name string required
 */
class TeamSaveRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Time"))
            ->setForm("/teams", Team::factory([], 1, [], false)->toArray(), RkReactRedux::TEAM)
            ->addComponents([
                Input::createString("name", "Nome")->setColsMedium(),
                Input::createString("description", "Descrição")->setColsFullWidth(),
                Selects::users("users", "Usuários")->setColsFullWidth(),
            ]);
    }
}

