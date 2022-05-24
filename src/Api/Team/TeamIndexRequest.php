<?php

namespace Rockapps\RkLaravel\Api\Team;

use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @bodyParam name string required
 */
class TeamIndexRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Times",'',[],[
                Button::createButtonLink("Novo Time", RkReactRoutes::TEAM . "/store", "primary", Icons::TEAM)
            ]))
            ->setFormCard(true)
            ->setForm("/teams",[],RkReactRedux::TEAM)
            ->addComponents([
                Input::createString('name','Nome'),
            ])->addTable((new Table())
                ->addColumnLink("Nome", "name", RkReactRoutes::TEAM, "id")
                ->addColumnString("Participantes", "users_count")
                ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
