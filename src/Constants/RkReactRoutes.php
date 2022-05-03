<?php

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
