<?php
/**
 * Created by PhpStorm.
 * User: erick
 * Date: 20/04/2019
 * Time: 09:38
 */

namespace Rockapps\RkLaravel\Constants;

use ReflectionClass;

class RkReactRoutes
{

    const ADDRESS = '/address';
    const DASHBOARD = '/dashboard';
    const LOG_REQUEST = '/log-request';
    const OPTION = '/option';
    const POST = '/post';
    const PRODUCT = '/product';
    const PARAMETER = '/parameter';

    /**
     * @return array
     * @codeCoverageIgnore
     */
    public static function ALL()
    {
        $reflectionClass = new ReflectionClass(self::class);
        return $reflectionClass->getConstants();
    }

}
