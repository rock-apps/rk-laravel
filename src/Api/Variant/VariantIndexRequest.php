<?php

namespace Rockapps\RkLaravel\Api\Variant;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam color string
 * @queryParam description string
 * @queryParam icon string
 * @queryParam icon_family string
 * @queryParam id numeric
 * @queryParam image string
 * @queryParam name string
 * @queryParam sequence numeric
 * @queryParam style string
 * @queryParam type string
 * @queryParam url string
 * @queryParam value string
 * @queryParam value_cast string
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class VariantIndexRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-INDEX-REQUEST-RULES-START ######
		'color' => 'nullable',
		'description' => 'nullable',
		'icon' => 'nullable',
		'icon_family' => 'nullable',
		'image' => 'nullable',
		'name' => 'nullable',
		'sequence' => 'nullable|numeric',
		'style' => 'nullable',
		'type' => 'nullable',
		'url' => 'nullable',
		'value' => 'nullable',
		'value_cast' => 'nullable',
		'medias_upload' => 'nullable|array',
		###### REPLACE-INDEX-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Lista de Variantes", "", [], [
                    Button::createButtonLink(
                        "Novo Variante",
                        RkReactRoutes::VARIANT . "/store",
                        "primary",
                        Icons::VARIANT
                    )
                ])
            )
            ->setFormCard(true)
            ->setForm("/variants", [], RkReactRedux::VARIANT)
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable(
                (new Table())
                    ->addColumnLink("Cód.", "id", RkReactRoutes::VARIANT, "id")
                    ->addColumnLink("Nome", "name", RkReactRoutes::VARIANT, "id")
                    ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
