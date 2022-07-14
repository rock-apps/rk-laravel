<?php

namespace Rockapps\RkLaravel\Api\Banner;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;


class BannerIndexRequest extends RequestBase
{

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Lista de Banners", "", [], [
                    Button::createButtonLink(
                        "Novo Banner",
                        RkReactRoutes::BANNER . "/store",
                        "primary",
                        Icons::BANK_TRANSFER
                    )
                ])
            )
            ->setFormCard(true)
            ->setForm("/banners", [], RkReactRedux::BANNER)
            ->addComponents([
                Number::createInputId("id"),
                Input::createString("title", 'Título'),
            ])->addTable(
                (new Table())
                    ->addColumnLink("Cód.", "id", RkReactRoutes::BANNER, "id")
                    ->addColumnAvatar("Imagem", "image")
                    ->addColumnString("Título", "title")
                    ->addColumnBool("Ativo", "active")
                    ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
