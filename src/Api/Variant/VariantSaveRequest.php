<?php

namespace Rockapps\RkLaravel\Api\Variant;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Variant;

/**
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-START ######
 * @bodyParam color string
 * @bodyParam description string
 * @bodyParam icon string
 * @bodyParam icon_family string
 * @bodyParam image string
 * @bodyParam name string
 * @bodyParam sequence numeric
 * @bodyParam style string
 * @bodyParam type string
 * @bodyParam url string
 * @bodyParam value string
 * @bodyParam value_cast string
 * @bodyParam medias_upload nullable
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-END ######
 */
class VariantSaveRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-SAVE-REQUEST-RULES-START ######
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
		###### REPLACE-SAVE-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Variantes"))
            ->setForm("/variants", Variant::factory([], 1, [], false)->toArray(), "variants")
            ->addComponents([
                Input::createString("name", "Nome")->setColsMedium(),
            ]);
    }
}

