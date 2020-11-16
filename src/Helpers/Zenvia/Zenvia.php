<?php

namespace Rockapps\RkLaravel\Helpers\Zenvia;

use PagarMe\Client;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\BankTransfer;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Subscription;
use Zenvia\Model\Sms;
use Zenvia\Model\SmsFacade;

class Zenvia
{
    /**
     * @param $to
     * @param $msg
     * @param null $schedule
     * @return \Zenvia\Model\SmsResponse
     */
    public static function sendSms($to, $msg, $schedule = null)
    {
        $api = self::initApi();

        $sms = new Sms();
        $to = preg_replace( '/[^0-9]/', '', $to );
        $sms->setTo($to);

        $sms->setMsg($msg);

        if($schedule) {
            $sms->setSchedule($schedule);
        }

        if(env('ZENVIA_FROM')) {
            $sms->setFrom(env('ZENVIA_FROM'));
        }

        return $api->send($sms);
    }

    /**
     * @return SmsFacade
     */
    public static function initApi()
    {
        $z_account = env('ZENVIA_ACCOUNT');
        $z_pw = env('ZENVIA_PASSWORD');

        if(!$z_account) throw new IntegrationException('O env ZENVIA_ACCOUNT não está configurado');
        if(!$z_pw) throw new IntegrationException('O env ZENVIA_PASSWORD não está configurado');

        return new SmsFacade(env('ZENVIA_ACCOUNT'), env('ZENVIA_PASSWORD'), env('ZENVIA_WEBSERVICE'));
    }


}
