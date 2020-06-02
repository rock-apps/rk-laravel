<?php


namespace Rockapps\RkLaravel\Routes;

use Dingo\Api\Routing\Router;
use Rockapps\RkLaravel\Api\Address\AddressController;
use Rockapps\RkLaravel\Api\Auth\AuthController;
use Rockapps\RkLaravel\Api\BankAccount\BankAccountController;
use Rockapps\RkLaravel\Api\Comment\CommentController;
use Rockapps\RkLaravel\Api\CreditCard\CreditCardController;
use Rockapps\RkLaravel\Api\Notification\NotificationController;
use Rockapps\RkLaravel\Api\Parameter\ParameterController;
use Rockapps\RkLaravel\Api\Payment\PaymentController;
use Rockapps\RkLaravel\Api\Plan\PlanController;
use Rockapps\RkLaravel\Api\PushNotification\PushNotificationController;
use Rockapps\RkLaravel\Api\Subscription\SubscriptionController;
use Rockapps\RkLaravel\Api\System\SystemController;
use Rockapps\RkLaravel\Api\User\UserController;
use Rockapps\RkLaravel\Api\User\UserLoggedController;

class Api
{
    public static function auth(Router $api, $customController = null)
    {
        $class = $customController ?? AuthController::class;
        $api->group(['prefix' => 'auth'], function (Router $api) use ($class) {
            $api->post('login', $class . '@login');
            $api->post('signup/{role}', $class . '@signUp');
            $api->post('recovery', $class . '@sendResetEmail');
            $api->post('reset', $class . '@resetPassword');
            $api->post('logout', $class . '@logout');
            $api->post('refresh', $class . '@refresh');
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
        $api->get('system/roles', SystemController::class . '@roleGetAll');
        $api->get('system/permissions', SystemController::class . '@permissionGetAll');
    }

    public static function notifications(Router $api)
    {
        $api->get('notifications', NotificationController::class . '@index');
        $api->get('notifications/unread', NotificationController::class . '@indexUnread');
        $api->put('notifications/read/all', NotificationController::class . '@markAllAsRead');
        $api->put('notifications/read/{id}', NotificationController::class . '@markAsRead');
    }

    public static function parameters(Router $api)
    {
        $api->get('parameters', ParameterController::class . '@index');
    }

    public static function parametersAdmin(Router $api)
    {
        $api->get('parameters/{id}', ParameterController::class . '@show');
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

    public static function comments(Router $api, $customClass = null)
    {
        $class = $customClass ?? CommentController::class;
        $api->post('comments', $class . '@store');
    }

    public static function commentsAdmin(Router $api, $customClass = null)
    {
        $class = $customClass ?? CommentController::class;
        $api->put('comments/{id}', $class . '@update');
        $api->get('comments', $class . '@index');
        $api->get('comments/{id}',$class. '@show');
        $api->delete('comments/{id}', $class . '@destroy');
    }

    public static function addresses(Router $api)
    {
        $api->get('addresses', AddressController::class . '@index');
        $api->get('addresses/{id}', AddressController::class . '@show');
        $api->post('addresses', AddressController::class . '@store');
        $api->delete('addresses/{id}', AddressController::class . '@destroy');
        $api->put('addresses/{id}', AddressController::class . '@update');
        $api->put('addresses/{id}/default', AddressController::class . '@setDefault');
    }

    public static function webhooks(Router $api)
    {
        $api->get('webhooks-pagarme', PaymentController::class . '@webhooksPagarMe');
        $api->post('webhooks-pagarme', PaymentController::class . '@webhooksPagarMe');
    }

    public static function payments(Router $api)
    {
        $api->get('payments', PaymentController::class . '@index');
        $api->get('payments/{id}', PaymentController::class . '@show');
    }

    public static function paymentsAdmin(Router $api)
    {
        $api->post('payments', PaymentController::class . '@store');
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

    public static function pushNotificationsAdmin(Router $api, $customController = null)
    {
        $class = $customController ?? PushNotificationController::class;
        $api->resource('push-notifications', $class);
        $api->put('push-notifications/{id}/status/{status}', $class.'@changeStatus');
    }

    public static function subscriptions(Router $api)
    {
        $api->get('subscriptions', SubscriptionController::class . '@index');
        $api->get('subscriptions/{id}', SubscriptionController::class . '@show');
        $api->post('subscriptions/subscribe', SubscriptionController::class . '@subscribe');
        $api->put('subscriptions/{id}/cancel', SubscriptionController::class . '@cancel');
    }

    public static function subscriptionsAdmin(Router $api)
    {
        $api->post('subscriptions', SubscriptionController::class . '@store');
        $api->put('subscriptions/{id}', SubscriptionController::class . '@update');
    }

    public static function users(Router $api)
    {
        $api->get('users', UserController::class . '@index');
        $api->get('users/{id}', UserController::class . '@show');
    }

    public static function usersAdmin(Router $api, $customClass = null)
    {
        $class = $customClass ?? UserController::class;
        $api->put('users/{id}', $class . '@update');
        $api->post('users', $class . '@store');
        $api->post('users/{user_id}/role/{role_id}', $class . '@roleAdd');
        $api->delete('users/{user_id}/role/{role_id}', $class . '@roleDestroy');
    }
}


