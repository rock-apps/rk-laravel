<?php

namespace Rockapps\RkLaravel\Api\LogRequest;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @queyrParam user
 * @queyrParam level
 * @queyrParam port
 * @queyrParam url
 * @queyrParam method
 * @queyrParam querystring
 * @queyrParam body
 * @queyrParam response_code
 * @queyrParam response_body
 * @queyrParam extra
 */
class LogRequestIndexRequest extends RequestBase
{
    public function rules()
    {
        return [
            'user' => 'sometimes',
            'level' => 'sometimes',
            'port' => 'sometimes',
            'url' => 'sometimes',
            'method' => 'sometimes',
            'querystring' => 'sometimes',
            'body' => 'sometimes',
            'response_code' => 'sometimes',
            'response_body' => 'sometimes',
            'extra' => 'sometimes',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Log Requests"))
            ->setFormCard(true)
            ->setForm("/log-requests", [], RkReactRedux::LOG_REQUEST)
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::LOG_REQUEST, "id")
                ->addColumnString( 'User','user_id')
//                ->addColumnString('level','level')
//                ->addColumnString('Port','port')
//                ->addColumnString('URL','url')
                ->addColumnString('Short Url','short_url')
                ->addColumnString('Method','method')
                ->addColumnString('Querystring','querystring')
                ->addColumnString('Body Req','body')
                ->addColumnString('Code','response_code')
                ->addColumnString('Body Resp','response_body')
                ->addColumnString('Size Req','request_size_format')
                ->addColumnString('Size Resp','response_size_format')
                ->addColumnString('cURL','curl')
                ->addColumnString('Duração','duration')
                ->addColumnString('Headers','headers')
                ->addColumnString('Extra','extra')
                ->addColumnDate("Criado", "created_at", "DD/MM/YY HH:mm")
            );
    }
}
