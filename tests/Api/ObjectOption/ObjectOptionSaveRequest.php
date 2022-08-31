<?php

namespace Rockapps\RkLaravel\Tests\Api\ObjectOption;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Models\ObjectOption;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
###### REPLACE-SAVE-REQUEST-ANOTATION-START ######
 * @bodyParam config_option_id numeric
 * @bodyParam object_id numeric
 * @bodyParam object_type string
 * @bodyParam medias_upload nullable
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-END ######
 */
class ObjectOptionSaveRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-SAVE-REQUEST-RULES-START ######
		'config_option_id' => 'nullable|numeric',
		'object_id' => 'nullable|numeric',
		'object_type' => 'nullable',
		'medias_upload' => 'nullable|array',
		###### REPLACE-SAVE-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Opções do Objeto"))
            ->setForm("/object-options", ObjectOption::factory([], 1, [], false)->toArray(), RkReactRedux::OBJECT_OPTION)
            ->addComponents([
                Input::createString("name", "Nome")->setColsMedium(),
            ]);
    }
}

