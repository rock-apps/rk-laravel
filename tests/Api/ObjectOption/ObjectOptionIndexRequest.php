<?php

namespace Rockapps\RkLaravel\Tests\Api\ObjectOption;

use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam config_option_id numeric
 * @queryParam id numeric
 * @queryParam object_id numeric
 * @queryParam object_type string
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class ObjectOptionIndexRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-INDEX-REQUEST-RULES-START ######
		'config_option_id' => 'nullable|numeric',
		'object_id' => 'nullable|numeric',
		'object_type' => 'nullable',
		'medias_upload' => 'nullable|array',
		###### REPLACE-INDEX-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Opções do Objeto","",[],[
                Button::createButtonLink("Novo Opções do Objeto", RkReactRoutes::OBJECT_OPTION . "/store", "primary", Icons::OBJECT_OPTION)
            ]))
            ->setFormCard(true)
            ->setForm("/object-options", [], RkReactRedux::OBJECT_OPTION)
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::OBJECT_OPTION, "id")
                ->addColumnLink("Nome", "name", RkReactRoutes::OBJECT_OPTION, "id")
                ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
