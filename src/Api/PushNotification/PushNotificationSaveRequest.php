<?php

namespace Rockapps\RkLaravel\Api\PushNotification;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Readonly;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Row;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\HelpersForms\Selects;
use Rockapps\RkLaravel\Models\PushNotification;

/**
 * @bodyParam name required string,
 * @bodyParam channel required string,
 * @bodyParam type required string,
 * @bodyParam destination required string,
 * @bodyParam scheduled_at required date,
 * @bodyParam title required string,
 * @bodyParam body nullable string,
 * @bodyParam object_type nullable string,
 * @bodyParam objecT_id nullable int,
 */
class PushNotificationSaveRequest extends RequestBase
{
    public function rules():array
    {
        return [
            'name' => 'required|string',
//            'status' => 'required|string',
//            'type' => 'required|string',
            'destination' => 'required|string',
            'scheduled_at' => 'required|date',
            'title' => 'required|string',
            'body' => 'nullable|string',
            'object_type' => 'nullable|string',
            'object_id' => 'nullable|numeric',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Notificação"))
            ->setForm("/push-notifications", PushNotification::factory([], 1, [], false)->toArray(), RkReactRedux::PUSH_NOTIFICATION)
            ->setFixParams(['type'=>'PUSH'])
            ->addComponents([
                Input::createString('id','Cód.')->setColsExtraSmall()->setDisabled(1),
                Input::createString('name','Nome da Campanha')->setColsInt(14)->setRequired(),
//                Input::createString('type','Tipo')->setRequired(),
                Date::createDateTime('scheduled_at','Data do Envio')->setRequired(),
                Selects::pushNotificationStatus()->setRequired()->setInitialValue(PushNotification::STATUS_SCHEDULED),
                Selects::pushNotificationDestinations()->setRequired(),
                Selects::users('destination_model_id_user','Usuário')->setShowIf('destination',['USER'])->setStoreOnField('destination_model_id'),
                Selects::teams('destination_model_id_team','Time')->setShowIf('destination',['TEAM'])->setStoreOnField('destination_model_id'),
                Selects::roles('destination_model_id_role','Papel')->setShowIf('destination',['ROLE'])->setStoreOnField('destination_model_id'),
//                Row::create([])->setColsFullWidth(),
                Input::createString('title','Título')->setRequired(),
                Input::createString('body','Mensagem')->setColsFullWidth(),
            ]);
    }
}
