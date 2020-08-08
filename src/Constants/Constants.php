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
    const DEFAULT_MARKETPLACE_USER_ID = 'DEFAULT_MARKETPLACE_USER_ID';
    const ROLE_ADMIN = 'admin';
    const ROLE_CUSTOMER = 'cliente';

    const CACHE_TTL = 50 * 1000;

    const PGM_DEFAULT_RECIPIENT_ID = 'PGM_DEFAULT_RECIPIENT_ID';
    const PGM_BOLETO_FEE = 'PGM_BOLETO_FEE';
    const PGM_SOFT_DESCRIPTOR = 'PGM_SOFT_DESCRIPTOR';
    const COMMENTS_DELETE_PUSH_TITLE = 'COMMENTS_DELETE_PUSH_TITLE';
    const COMMENTS_DELETE_PUSH_BODY = 'COMMENTS_DELETE_PUSH_BODY';
    const CONTACT_MAIL_TO = 'CONTACT_MAIL_TO';
    const CONTACT_MAIL_SUBJECT = 'CONTACT_MAIL_SUBJECT';


    /**
     * @return array
     */
    public static function ALL()
    {
        $reflectionClass = new ReflectionClass(self::class);
        return $reflectionClass->getConstants();
    }

}
