<?php

namespace Rockapps\RkLaravel\Api\Post;

use Rockapps\RkLaravel\Api\Assignee\AssigneeSaveRequest;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Tabs;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\TabPage;

class PostTabRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new TabPage(RkReactRedux::POST))
            ->setPageHeader(PageHeader::create('Formulário de Comunicado'))
            ->setTab([
                Tabs::createTabPane('Informações', PostSaveRequest::class, '', Icons::PANEL_INFO),
                Tabs::createTabPane('Permissões', AssigneeSaveRequest::class, '', Icons::ASSIGNEE),
            ]);
    }

}

