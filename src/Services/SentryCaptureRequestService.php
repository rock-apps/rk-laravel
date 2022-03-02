<?php

namespace Rockapps\RkLaravel\Services;

class SentryCaptureRequestService
{
    public static function handle()
    {
//        $user = \Auth::getUser();
//        if (
//            $user && (
//            in_array(env('APP_ENV'), ['homolog', 'local']) ||
//            Str::contains($user->email, '@rockapps.com.br') ||
//            $user->email === 'vt.medeiros@gmail.com' ||
//            Str::contains($user->id, 27)
//            )
//        {
//            return true;
//        }

        return false;
    }

}
