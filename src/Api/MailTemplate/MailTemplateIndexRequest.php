<?php

namespace Rockapps\RkLaravel\Api\MailTemplate;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam html_template string
 * @queryParam id numeric
 * @queryParam mailable string
 * @queryParam name string
 * @queryParam subject string
 * @queryParam substitutions string
 * @queryParam text_template string
 * @queryParam type string
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class MailTemplateIndexRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Templates de E-mails","",[],[
                Button::createButtonLink("Novo Template", RkReactRoutes::TEMPLATE_EMAIL . "/store", "primary", Icons::TEMPLATE_EMAIL)
            ]))
            ->setFormCard(true)
            ->setForm("/mail-templates",[],"mail_templates")
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::TEMPLATE_EMAIL, "id")
                ->addColumnLink("Nome", "name", RkReactRoutes::TEMPLATE_EMAIL, "id")
                ->addColumnString("Tipo", "type")
                ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
