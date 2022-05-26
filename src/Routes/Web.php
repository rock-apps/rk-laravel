<?php

namespace Rockapps\RkLaravel\Routes;

use Rockapps\RkLaravel\Http\Controllers\Auth\ActivateEmailController;
use Rockapps\RkLaravel\Http\Controllers\Auth\LogoutController;
use Rockapps\RkLaravel\Http\Controllers\Auth\PasswordChangedController;
use Rockapps\RkLaravel\Http\Controllers\HomeBaseController;

class Web
{
    public static function routes(): void
    {
        \Route::get('/', HomeBaseController::class . '@index')->name('home');
        \Route::get('/logout', LogoutController::class . '@index')->name('logout');
        \Route::get('/passwordChanged', PasswordChangedController::class . '@index')->name('passwordChanged');
        \Route::get('/activation/email/{token}', ActivateEmailController::class . '@index');
        \Route::get('/home', HomeBaseController::class . '@index')->name('home');
        \Auth::routes();
    }

}


