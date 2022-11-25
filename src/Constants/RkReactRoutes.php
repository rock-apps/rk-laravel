<?php

namespace Rockapps\RkLaravel\Constants;

use ReflectionClass;

class RkReactRoutes
{
    public const ADDRESS = '/address';
    public const ASSIGNEE = '/assignee';
    public const BANK_TRANSFER = '/bank-transfer';
    public const BANNER = '/banner';
    public const COMPANY = '/company';
    public const CONFIG_OPTIONS = '/config-options';
    public const DASHBOARD = '/dashboard';
    public const EMPLOYEE = '/employee';
    public const LOG_REQUEST = '/log-request';
    public const OPTION = '/option';
    public const ORDER = '/order';
    public const ORDER_ITEM = '/order-item';
    public const JOB_RUN = '/job-run';
    public const PARAMETER = '/parameter';
    public const PAYMENT = '/payments';
    public const POST = '/post';
    public const POST_VIEW = '/post/view';
    public const PUSH_NOTIFICATION = '/push-notification';
    public const PRODUCT = '/product';
    public const REPORT = '/report';
    public const TEAM = '/team';
    public const USER = '/user';
    public const TEMPLATE_EMAIL = '/mail-template';
    public const DEV_ARTISAN = '/dev/artisan';
    public const DEV_FORM_INPUTS = '/dev/form-inputs';
    public const DEV_COMPONENTS = '/dev/components';
    public const ROLES = '/roles';
    public const PERMISSIONS = '/permissions';

    /**
     * @return array
     * @codeCoverageIgnore
     */
    public static function ALL(): array
    {
        return (new ReflectionClass(self::class))->getConstants();
    }

}
