<?php

namespace Rockapps\RkLaravel\Api\Banner;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\File;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Banner;

/**
 *
 * @bodyParam title string required Título do banner
 * @bodyParam active boolean required Título do banner
 * @bodyParam object_id integer
 * @bodyParam object_type string
 * @bodyParam position string
 * @bodyParam image_upload file Arquivo de imagem do banner
 * @bodyParam medias_upload file Arquivos de imagem do banner
 */
class BannerSaveRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Banner"))
            ->setFormCard(true)
            ->setForm("/banners", Banner::factory([], 1, [], false)->toArray(), RkReactRedux::BANNER)
            ->setOnSubmitRefreshWithKey(RkReactRoutes::BANNER . '/::')
            ->addComponents([
                Input::createString('title', 'Título')->setColsMedium(),
                Input::createString('link_url', 'Link URL')->setColsFullWidth(),
                Switche::create('active', 'Ativo')->setColsFullWidth(),
                File::createFileSingleUrl('image_upload', 'Imagem')->setColsFullWidth(),
            ]);
    }

    public function rules()
    {
        return [
            'title' => 'required|string',
            'active' => 'required|boolean',
            'object_id' => 'required|numeric',
            'object_type' => 'required|string',
            'position' => 'nullable|string',
            'image_upload' => 'nullable',
            'medias_upload' => 'nullable'
        ];
    }
}
