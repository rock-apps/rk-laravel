<?php
/**
 * Created by PhpStorm.
 * User: erick
 * Date: 20/04/2019
 * Time: 09:38
 */

namespace Rockapps\RkLaravel\Constants;

use ReflectionClass;
use ReflectionException;

class Constants
{
    const ROLE_ADMIN = 'admin';
    const ROLE_CUSTOMER = 'cliente';

    const CACHE_TTL = 50 * 1000;

    const PGM_SOFT_DESCRIPTOR = 'PGM_SOFT_DESCRIPTOR';
    const COMMENTS_DELETE_PUSH_TITLE = 'COMMENTS_DELETE_PUSH_TITLE';
    const COMMENTS_DELETE_PUSH_BODY = 'COMMENTS_DELETE_PUSH_BODY';


    /**
     * @return array
     * @throws ReflectionException
     */
    public static function ALL()
    {
        $reflectionClass = new ReflectionClass(self::class);
        return $reflectionClass->getConstants();
    }

}
