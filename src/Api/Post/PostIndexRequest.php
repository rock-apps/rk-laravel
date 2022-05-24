<?php

namespace Rockapps\RkLaravel\Api\Post;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Post;

/**
 * @queryParam title
 * @queryParam heading
 * @queryParam status
 * @queryParam slug
 * @queryParam owner_id
 * @queryParam owner_type
 * @queryParam visibility
 */
class PostIndexRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string',
            'heading' => 'nullable|string',
            'status' => 'nullable|string|in:DRAFT,PENDING,APPROVED',
            'owner_id' => 'nullable|numeric',
            'owner_type' => 'nullable|string',
            'visibility' => 'nullable|string',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Comunicados", '', [], [
                Button::createButtonLink("Novo Comunicado", RkReactRoutes::POST . "/store", "primary", Icons::POST)
            ]))
            ->setFormCard(true)
            ->setForm('/posts', [], RkReactRedux::POST)
            ->addComponents([
                Number::createInputId('id'),
                Input::createString('title', 'Título'),
                Select::createSelectAction('category_id', '/config-options', 'name', ['type' => Constants::CO_CAT_POSTS], 'Categoria'),
                Select::createSelectAction('priority_id', '/config-options', 'name', ['type' => Constants::CO_PRIORIDADES], 'Prioridade'),
                Select::createSelect('status', collect(Post::STATUSES)->map(function ($v) {
                    return Select::buildOption($v, Post::STATUS_NAME[$v]);
                }), 'Status'),
            ])
            ->addTable((new \Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table())
                ->addColumnLink('Título', 'title', RkReactRoutes::POST, 'id')
//                ->addColumnString('Subtítulo', 'heading')
                ->addColumnString('Categoria', 'category_name', 150)
                ->addColumnString('Status', 'status_name', 150)
                ->addColumnTag('Prioridade', 'priority', 150)
                ->addColumnFile('Anexos', 'medias', 50)
                ->addColumnDate('Início da Publicação', 'start_at', 'DD/MM/YY HH:mm', 150)
                ->addColumnDate('Fim da Publicação', 'end_at', 'DD/MM/YY HH:mm', 150)
                ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm', 150)
            );
    }
}
