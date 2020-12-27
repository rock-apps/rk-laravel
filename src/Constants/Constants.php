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
    const ROLE_USER = 'user';
    const ROLE_CUSTOMER = 'cliente';
    const ROLE_COMPANY = 'empresa';

    const CACHE_TTL = 50 * 1000;

    const PGM_DEFAULT_RECIPIENT_ID = 'PGM_DEFAULT_RECIPIENT_ID';
    const PGM_BOLETO_FEE = 'PGM_BOLETO_FEE';
    const PGM_SOFT_DESCRIPTOR = 'PGM_SOFT_DESCRIPTOR';
    const COMMENTS_DELETE_PUSH_TITLE = 'COMMENTS_DELETE_PUSH_TITLE';
    const COMMENTS_DELETE_PUSH_BODY = 'COMMENTS_DELETE_PUSH_BODY';
    const CONTACT_MAIL_TO = 'CONTACT_MAIL_TO';
    const CONTACT_MAIL_SUBJECT = 'CONTACT_MAIL_SUBJECT';


    const PGM_FIXED_TAX = 'PGM_FIXED_TAX'; //R$ 1,20;
    const PGM_RECEIVABLE_DEFAULT_TAX = 'PGM_RECEIVABLE_DEFAULT_TAX'; //0.85;
    const PGM_RECEIVABLE_MAIN_ID = 'PGM_RECEIVABLE_MAIN_ID'; //0.85;
    const PGM_CHARGE_PROCESSING_FEE_MAIN = 'PGM_CHARGE_PROCESSING_FEE_MAIN';
    const PGM_CHARGE_PROCESSING_FEE_MARKETPLACE = 'PGM_CHARGE_PROCESSING_FEE_MARKETPLACE';
    const PGM_LIABLE_MARKETPLACE = 'PGM_LIABLE_MARKETPLACE';
    const PGM_LIABLE_MAIN = 'PGM_LIABLE_MAIN';

    /**
     * @return array
     */
    public static function ALL()
    {
        $reflectionClass = new ReflectionClass(self::class);
        return $reflectionClass->getConstants();
    }

}
