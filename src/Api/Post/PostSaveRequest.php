<?php

namespace Rockapps\RkLaravel\Api\Post;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\File;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Html;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\Post;

/**
 * @bodyParam name string required
 * @bodyParam description string
 * @bodyParam headline string
 * @bodyParam content string
 * @bodyParam slug string
 * @bodyParam color_front string
 * @bodyParam color_back string
 * @bodyParam icon string
 * @bodyParam active boolean required
 * @bodyParam index string
 * @bodyParam model_type string required Verificar as opções disponíveis conforme o projeto
 */
class PostSaveRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setFormCard(false)
            ->setForm('/posts', Post::factory([], 1, [], false)->toArray(), RkReactRedux::POST)
            ->setOnSubmitRefreshWithKey(RkReactRoutes::POST . '/::')
            ->addComponents([
                Input::createString('title', 'Título')->setColsMedium(),
                Input::createString('heading', 'Subtítulo')->setColsMedium(),
                Select::createSelect('status', collect(Post::STATUSES)->map(function ($v) {
                    return Select::buildOption($v, Post::STATUS_NAME[$v]);
                }), 'Status'),
                Select::createSelect('priority_id', ConfigOption::whereType(Constants::CO_PRIORIDADES)->get()->map(function (ConfigOption $co) {
                    return Select::buildOption($co->id, $co->name);
                }), 'Prioridade')->setColsSmall(),
                Select::createSelectAction('category_id', '/config-options', 'name', ['type' => Constants::CO_CAT_POSTS], 'Categoria'),
                Date::createDateTime('start_at', 'Início da Publicação'),
                Date::createDateTime('end_at', 'Fim da Publicação'),
                Html::create('content', 'Conteúdo')->setColsFullWidth(),
                File::createFileMultiple('medias_upload', 'Anexos'),
            ]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'heading' => 'nullable|string',
            'slug' => 'nullable|string',
            'content' => 'nullable|string',
            'status' => 'required|string|in:DRAFT,PENDING,APPROVED',
            'type' => 'nullable|string',
            'owner_id' => 'nullable|numeric',
            'owner_type' => 'nullable|string',
            'visibility' => 'nullable|string',
            'approved_at' => 'nullable|date',
            'posted_at' => 'nullable|date',
        ];
    }
}
