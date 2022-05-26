<?php

namespace Rockapps\RkLaravel\Routes;

class Web
{
    public static function routes(): void
    {
        \Route::get('/', \Rockapps\RkLaravel\Http\Controllers\HomeBaseController::class . '@index')->name('root');
        \Route::get('/passwordChanged', \Rockapps\RkLaravel\Http\Controllers\Auth\PasswordChangedController::class . '@index')->name('passwordChanged');
        \Route::get('/activation/email/{token}', \Rockapps\RkLaravel\Http\Controllers\Auth\ActivateEmailController::class . '@index');
        \Route::get('/home', \Rockapps\RkLaravel\Http\Controllers\HomeBaseController::class . '@index')->name('home');
        \Route::get('password/reset', \Rockapps\RkLaravel\Http\Controllers\Auth\ForgotPasswordController::class . '@showLinkRequestForm')->name('password.request');
        \Route::post('password/email', \Rockapps\RkLaravel\Http\Controllers\Auth\ForgotPasswordController::class . '@sendResetLinkEmail')->name('password.email');
        \Route::get('password/reset/{token}', \Rockapps\RkLaravel\Http\Controllers\Auth\ResetPasswordController::class . '@showResetForm')->name('password.reset');
        \Route::post('password/reset', \Rockapps\RkLaravel\Http\Controllers\Auth\ResetPasswordController::class . '@reset')->name('password.update');
        \Route::get('login', \Rockapps\RkLaravel\Http\Controllers\Auth\LoginController::class . '@showLoginForm')->name('login');
        \Route::post('login', \Rockapps\RkLaravel\Http\Controllers\Auth\LoginController::class . '@login');
        \Route::post('logout', \Rockapps\RkLaravel\Http\Controllers\Auth\LoginController::class . '@logout')->name('logout');
        \Route::get('logout', \Rockapps\RkLaravel\Http\Controllers\Auth\LogoutController::class . '@index')->name('logout-get');
    }

}


