<?php

namespace Rockapps\RkLaravel\Helpers;

use Sentry\Severity;
use Sentry\State\Hub;
use Sentry\State\Scope;

class Sentry
{
    public static function capture($message, $data = [], $severity = null)
    {
        return;
        /** @var Hub $hub */
        $hub = app('sentry');

        self::addContent($data);

        if (!$severity) {
            return $hub->captureMessage($message, Severity::DEBUG());
        }
        return $hub->captureMessage($message, $severity);
    }

    public static function addContent($data)
    {
        return;
        /** @var Hub $hub */
        $hub = app('sentry');

        $hub->configureScope(function (Scope $scope) use ($data) {

            if (is_array($data)) {
                foreach ($data as $k => $v) {
                    $scope->setExtra($k, $v);
                }
            } elseif ($data) {
                $scope->setExtra('extra_content', $data);
            }
        });

    }
}
