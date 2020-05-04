<?php


namespace Rockapps\RkLaravel\Routes;

use Dingo\Api\Routing\Router;
use Rockapps\RkLaravel\Api\Address\AddressController;
use Rockapps\RkLaravel\Api\Auth\ForgotPasswordController;
use Rockapps\RkLaravel\Api\Auth\LoginController;
use Rockapps\RkLaravel\Api\Auth\LogoutController;
use Rockapps\RkLaravel\Api\Auth\RefreshController;
use Rockapps\RkLaravel\Api\Auth\ResetPasswordController;
use Rockapps\RkLaravel\Api\Auth\SignUpController;
use Rockapps\RkLaravel\Api\BankAccount\BankAccountController;
use Rockapps\RkLaravel\Api\CreditCard\CreditCardController;
use Rockapps\RkLaravel\Api\Notification\NotificationController;
use Rockapps\RkLaravel\Api\Parameter\ParameterController;
use Rockapps\RkLaravel\Api\Payment\PaymentController;
use Rockapps\RkLaravel\Api\Plan\PlanController;
use Rockapps\RkLaravel\Api\Subscription\SubscriptionController;
use Rockapps\RkLaravel\Api\System\SystemController;
use Rockapps\RkLaravel\Api\User\UserController;
use Rockapps\RkLaravel\Api\User\UserLoggedController;

class Api
{
    public static function auth(Router $api)
    {
        $api->group(['prefix' => 'auth'], function (Router $api) {
            $api->post('login', LoginController::class . '@login');
            $api->post('signup/{role}', SignUpController::class . '@signUp');
            $api->post('recovery', ForgotPasswordController::class . '@sendResetEmail');
            $api->post('reset', ResetPasswordController::class . '@resetPassword');
            $api->post('logout', LogoutController::class . '@logout');
            $api->post('refresh', RefreshController::class . '@refresh');
        });
    }

    public static function userLogged(Router $api)
    {
        $api->get('user/me', UserLoggedController::class . '@me');
        $api->put('user/me', UserLoggedController::class . '@updateMe');
        $api->post('user/invite', UserLoggedController::class . '@invite');
        $api->post('user/device/{registration_id}', UserLoggedController::class . '@addDevice');
        $api->delete('user/device/{registration_id}', UserLoggedController::class . '@removeDevice');
    }

    public static function system(Router $api)
    {
        $api->get('files/view/{name}', SystemController::class . '@fileView');
        $api->get('system/roles', SystemController::class . '@roleGetAll');
        $api->get('system/permissions', SystemController::class . '@permissionGetAll');
    }

    public static function notifications(Router $api)
    {
        $api->get('notifications', NotificationController::class . '@index');
        $api->get('notifications/unread', NotificationController::class . '@indexUnread');
        $api->put('notifications/read/{id}', NotificationController::class . '@markAsRead');
        $api->put('notifications/read', NotificationController::class . '@markAllAsRead');
    }

    public static function parameters(Router $api)
    {
        $api->get('parameters', ParameterController::class . '@index');
    }

    public static function parametersAdmin(Router $api)
    {
        $api->put('parameters/{id}', ParameterController::class . '@update');
    }

    public static function bankAccounts(Router $api)
    {
        $api->get('bank-accounts', BankAccountController::class . '@index');
//        $api->get('bank-accounts/{id}',BankAccountController::class. '@show');
        $api->post('bank-accounts', BankAccountController::class . '@store');
        $api->delete('bank-accounts/{id}', BankAccountController::class . '@destroy');
    }

    public static function creditCards(Router $api)
    {
        $api->get('credit-cards', CreditCardController::class . '@index');
//        $api->get('credit-cards/{id}',CreditCardController::class. '@show');
        $api->post('credit-cards', CreditCardController::class . '@store');
        $api->delete('credit-cards/{id}', CreditCardController::class . '@destroy');
        $api->put('credit-cards/{id}/default', CreditCardController::class . '@setDefault');
    }

    public static function addresses(Router $api)
    {
        $api->get('addresses', AddressController::class . '@index');
        $api->get('addresses/{id}', AddressController::class . '@show');
        $api->post('addresses', AddressController::class . '@store');
        $api->delete('addresses/{id}', AddressController::class . '@destroy');
        $api->put('addresses/{id}/default', AddressController::class . '@setDefault');
    }

    public static function webhooks(Router $api)
    {
        $api->get('webhooks-pagarme', PaymentController::class . '@webhooksPagarMe');
    }

    public static function payments(Router $api)
    {
        $api->get('payments', PaymentController::class . '@index');
        $api->get('payments/{id}', PaymentController::class . '@show');
    }

    public static function paymentsAdmin(Router $api)
    {
        $api->put('payments/{id}', PaymentController::class . '@update');
        $api->put('payments/{id}/status/{status}', PaymentController::class . '@changeStatus');
    }

    public static function plans(Router $api)
    {
        $api->get('plans', PlanController::class . '@index');
        $api->get('plans/{id}', PlanController::class . '@show');
    }

    public static function plansAdmin(Router $api)
    {
        $api->put('plans/{id}', PlanController::class . '@update');
        $api->post('plans', PlanController::class . '@store');
    }

    public static function subscriptions(Router $api)
    {
        $api->get('subscriptions', SubscriptionController::class . '@index');
        $api->get('subscriptions/{id}', SubscriptionController::class . '@show');
        $api->post('subscriptions/subscribe', SubscriptionController::class . '@subscribe');
    }

    public static function subscriptionsAdmin(Router $api)
    {
        $api->post('subscriptions/{id}/cancel', SubscriptionController::class . '@cancel');
        $api->post('subscriptions/add-to-user', SubscriptionController::class . '@addToUser');
    }

    public static function users(Router $api)
    {
        $api->get('users', UserController::class . '@index');
        $api->get('users/{id}', UserController::class . '@show');
    }

    public static function usersAdmin(Router $api)
    {
        $api->put('users/{id}', UserController::class . '@update');
        $api->post('users', UserController::class . '@store');
        $api->post('users/{user_id}/role/{role_id}', UserController::class . '@roleAdd');
        $api->delete('users/{user_id}/role/{role_id}', UserController::class . '@roleDestroy');
    }
}


