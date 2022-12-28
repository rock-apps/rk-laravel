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
		'color' => 'nullable|max:191',
		'description' => 'nullable|max:191',
		'icon' => 'nullable|max:191',
		'icon_family' => 'nullable|max:191',
		'image' => 'nullable|max:191',
		'name' => 'nullable|max:191',
		'sequence' => 'nullable|numeric',
		'style' => 'nullable|max:191',
		'type' => 'nullable|max:191',
		'url' => 'nullable',
		'value' => 'nullable|max:191',
		'value_cast' => 'nullable|max:191',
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
