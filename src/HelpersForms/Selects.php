<?php

namespace Rockapps\RkLaravel\HelpersForms;


use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\FormInputBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Models\BankTransfer;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Services\PushNotificationService;

use function config;

class Selects
{
    public static function configOptionMultiple(
        $config_type,
        $field,
        $label,
        $custom_name = 'name',
        $fixParams = []
    ): Select {
        return self::configOption($config_type, $field, $label, $custom_name, $fixParams)
            ->setMultiple();
    }

    public static function configOption($config_type, $field, $label, $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelect(
            $field,
            ConfigOption::where('type', $config_type)
                ->when($fixParams, function (Builder $b) use ($fixParams) {
                    foreach ($fixParams as $field => $value) {
                        $b->where($field, $value);
                    }
                    return $b;
                })
                ->get()->map(function (ConfigOption $o) use ($custom_name) {
                    return Select::buildOption(
                        $o->id,
                        $o->getAttribute($custom_name) . ($o->active ? '' : ' (inativo)')
                    );
                }),
            $label
        );
    }

    public static function pushNotificationStatus($field = 'status', $label = 'Status'): Select
    {
        return Select::createSelect($field, [
            Select::buildOption(PushNotification::STATUS_SCHEDULED, 'Agendado'),
            Select::buildOption(PushNotification::STATUS_SENDING, 'Enviando'),
            Select::buildOption(PushNotification::STATUS_FINISHED, 'Finalizado'),
        ], $label);
    }

    public static function pushNotificationDestinations($field = 'destination', $label = 'Destinatários'): Select
    {
        $service = config('rk-laravel.push_notification.service', PushNotificationService::class);

        return Select::createSelect(
            $field,
            collect($service::destinations())->map(function ($item) {
                return Select::buildOption($item['key'], $item['label']);
            }),
            $label
        );
    }

    public static function configOptionAction(
        $config_type,
        $field,
        $label,
        $custom_name = 'name',
        $fixParams = []
    ): Select {
        return Select::createSelectAction(
            $field,
            '/config-options',
            $custom_name,
            array_merge($fixParams, ['type' => $config_type]),
            $label
        );
    }

    public static function objects($field = 'object_type', $label = 'Tipo de Objeto'): Select
    {
        return Select::createSelect($field, [
//            Select::buildOption(Task::class, 'Atividades'),
//            Select::buildOption(Purchase::class, 'Compras'),
        ], $label)->setColsSmall();
    }

    public static function bankTransferStatus($field = 'status', $label = 'Status'): Select
    {
        $opts = ConfigOption::where('type', Constants::BANK_TRANSFER_STATUS)->get();

        if ($opts) {
            return Select::createSelect(
                $field,
                collect(BankTransfer::STATUSES)->map(function ($status) {
                    return Select::buildOption($status, BankTransfer::STATUS_NAME[$status]);
                }),
                $label
            )->setColsSmall();
        }

        return Select::createSelect(
            $field,
            $opts->map(function (ConfigOption $c) {
                return Select::buildOption($c->short_name ?: $c->name, $c->name);
            }),
            $label
        )
            ->setColsSmall();
    }

    public static function bankTransferTypes($field = 'type', $label = 'Tipo'): Select
    {
        return Select::createSelectSimpleArray($field, BankTransfer::TYPES, $label)->setColsSmall();
    }

    public static function bankTransferGateways(
        $field = 'gateway',
        $label = 'Gateway'
    ): FormInputBase {
        return Select::createSelectSimpleArray($field, BankTransfer::GATEWAYS, $label)
            ->setInitialValue(BankTransfer::GATEWAY_MANUAL)
            ->setColsSmall();
    }

    public static function paymentMethods(
        $field = 'payment_method_id',
        $label = 'Método de Pagamento',
        $fixParams = []
    ): Select {
        return Select::createSelectAction($field, '/payment-methods', 'name', $fixParams, $label);
    }

    public static function users($field, $label, $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/users', $custom_name, $fixParams, $label);
    }

    public static function teams($field, $label, $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/teams', $custom_name, $fixParams, $label);
    }

    public static function roles($field, $label, $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/roles', $custom_name, $fixParams, $label);
    }

    public static function usersByRole($field, $label, string $role, $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction(
            $field,
            '/users',
            $custom_name,
            array_merge([
                'roles' => $role
            ], $fixParams),
            $label
        );
    }

    public static function companies($field, $label = 'Empresa', $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/companies', $custom_name, $fixParams, $label);
    }

    public static function products($field, $label = 'Produto', $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/products', $custom_name, $fixParams, $label);
    }

    public static function plans($field, $label = 'Plano', $custom_name = 'name', $fixParams = []): Select
    {
        return Select::createSelectAction($field, '/plans', $custom_name, $fixParams, $label);
    }

    public static function usersByRoleMultiples(
        $field,
        $label,
        string $role,
        $custom_name = 'name',
        $fixParams = []
    ): Select {
        return Select::createSelectActionMultiple(
            $field,
            '/users',
            $custom_name,
            array_merge([
                'roles' => $role
            ], $fixParams),
            $label
        );
    }

    public static function recurrenceFrequence($field = 'recurrence.freq', $label = 'Periodicidade'): Select
    {
        return Select::createSelect($field, [
            Select::buildOption('YEARLY', 'Anual'),
            Select::buildOption('MONTHLY', 'Mensal'),
            Select::buildOption('WEEKLY', 'Semanal'),
            Select::buildOption('DAILY', 'Diário'),
//        Select::buildOption('HOURLY','HOURLY'),
//        Select::buildOption('MINUTELY','MINUTELY'),
//        Select::buildOption('SECONDLY','SECONDLY'),
        ], $label);
    }

    public static function recurrenceByDay(
        $field = 'recurrence.by_day',
        $label = 'Dias da Semana',
        $frq_field = 'recurrence.freq'
    ): Select {

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return Select::createSelect($field, [
            Select::buildOption('MO', 'Segunda'),
            Select::buildOption('TU', 'Terça'),
            Select::buildOption('WE', 'Quarta'),
            Select::buildOption('TH', 'Quinta'),
            Select::buildOption('FR', 'Sexta'),
            Select::buildOption('SA', 'Sábado'),
            Select::buildOption('SU', 'Domingo'),
        ], $label)
            ->setShowIf($frq_field,['MONTHLY','YEARLY'])
            ->setPropsToInput('mode', 'multiple');
    }

    public static function recurrenceByMonth(
        $field = 'recurrence.by_month',
        $label = 'Meses',
        $frq_field = 'recurrence.freq'
    ): Select {

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return Select::createSelect($field, [
            Select::buildOption(1,'Janeiro'),
            Select::buildOption(2,'Fevereiro'),
            Select::buildOption(3,'Março'),
            Select::buildOption(4,'Abril'),
            Select::buildOption(5,'Maio'),
            Select::buildOption(6,'Junho'),
            Select::buildOption(7,'Julho'),
            Select::buildOption(8,'Agosto'),
            Select::buildOption(9,'Setembro'),
            Select::buildOption(10,'Outubro'),
            Select::buildOption(11,'Novembro'),
            Select::buildOption(12,'Dezembro'),
        ], $label)
//            ->setRequired(true)
            ->setShowIf($frq_field,['MONTHLY','YEARLY'])
            ->setPropsToInput('mode', 'multiple');
    }

    public static function recurrenceLimitMode(
        $field = 'recurrence.limit_mode',
        $label = 'Limites'
    ): Select
    {

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return Select::createSelectSimpleArray($field, ['Ilimitado','Quantidade','Até uma Data'], $label);
    }


    public static function recurrenceByMonthDay(
        $field = 'recurrence.by_month_day',
        $label = 'Dias do Mês'
    ): Select {

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return Select::createSelect($field, [
            Select::buildOption(1,1),
            Select::buildOption(2,2),
            Select::buildOption(3,3),
            Select::buildOption(4,4),
            Select::buildOption(5,5),
            Select::buildOption(6,6),
            Select::buildOption(7,7),
            Select::buildOption(8,8),
            Select::buildOption(9,9),
            Select::buildOption(10,10),
            Select::buildOption(11,11),
            Select::buildOption(12,12),
            Select::buildOption(13,13),
            Select::buildOption(14,14),
            Select::buildOption(15,15),
            Select::buildOption(16,16),
            Select::buildOption(17,17),
            Select::buildOption(18,18),
            Select::buildOption(19,19),
            Select::buildOption(20,20),
            Select::buildOption(21,21),
            Select::buildOption(22,22),
            Select::buildOption(23,23),
            Select::buildOption(24,24),
            Select::buildOption(25,25),
            Select::buildOption(26,26),
            Select::buildOption(27,27),
            Select::buildOption(28,28),
            Select::buildOption(29,29),
            Select::buildOption(30,30),
            Select::buildOption(31,31),
        ], $label)
            ->setRequired(false)
            ->setTooltip('Repetirá em todos os dias selecionados, em todos os meses')
            ->setPropsToInput('mode', 'multiple');
    }
}
