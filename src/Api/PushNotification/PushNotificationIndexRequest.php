<?php

namespace Rockapps\RkLaravel\Api\PushNotification;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\HelpersForms\Selects;

/**
 * @queryParam object_type
 * @queryParam object_id
 * @queryParam destination
 * @queryParam type
 * @queryParam status
 * @queryParam scheduled_at_start
 * @queryParam scheduled_at_end
 */
class PushNotificationIndexRequest extends RequestBase
{

    public function rules(): array
    {
        return [
            'object_type' => 'sometimes|string',
            'object_id' => 'sometimes|integer',
            'destination' => 'sometimes|string',
            'type' => 'sometimes|string',
            'status' => 'sometimes|string',
            'scheduled_at_start' => 'sometimes|date',
            'scheduled_at_end' => 'sometimes|date',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Push Notifications", "", [], [
                Button::createButtonLink("Nova Notificação", RkReactRoutes::PUSH_NOTIFICATION . "/store", "primary", Icons::PUSH_NOTIFICATION)
            ]))
            ->setFormCard(true)
            ->setForm("/push-notifications", [], RkReactRedux::PUSH_NOTIFICATION)
            ->addComponents([
                Number::createInputId('id'),
                Input::createString('title','Título'),
                Selects::pushNotificationStatus(),
                Selects::pushNotificationDestinations(),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::PUSH_NOTIFICATION, "id")
                ->addColumnString("Nome", "name")
                ->addColumnString("Título", "title")
                ->addColumnString("Status", "status_name")
                ->addColumnString("Destinatário", "destination")
                ->addColumnDate("Agendamento", "scheduled_at", "DD/MM/YY HH:mm")
                ->addColumnPercent( '%','_total_perc',0,'','','','Percentual')
                ->addColumnNumber( 'T','_total_count',0,'','','','Total de Envios')
                ->addColumnNumber( 'E','_total_error',0,'','','','Erro')
                ->addColumnNumber( 'S','_total_success',0,'','','','Sucesso')
                ->addColumnNumber( 'A','_total_waiting',0,'','','','Aguardando Envio')
            );
    }

}
