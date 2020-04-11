<?php

use \Rockapps\RkLaravel\Api\Chat\ChatController;
use App\Api\V1\Controllers\CombatController;
use App\Api\V1\Controllers\CoreController;
use App\Api\V1\Controllers\CreditCardController;
use App\Api\V1\Controllers\Notification\NotificationController;
use App\Api\V1\Controllers\OrderController;
use App\Api\V1\Controllers\PaymentController;
use App\Api\V1\Controllers\PlayerController;
use App\Api\V1\Controllers\PostController;
use App\Api\V1\Controllers\QuestionController;
use App\Api\V1\Controllers\RankingController;
use App\Api\V1\Controllers\RoundController;
use App\Api\V1\Controllers\StageController;
use App\Api\V1\Controllers\System\ParameterController;
use App\Api\V1\Controllers\System\SystemController;
use App\Api\V1\Controllers\TournamentController;
use App\Api\V1\Controllers\TournamentRegistrationController;
use App\Api\V1\Controllers\TrapController;
use App\Api\V1\Controllers\User\UserController;
use Dingo\Api\Routing\Router;

/** @var Router $api */
$api = app(Router::class);

$api->version('v1', function (Router $api) {

    $api->group(['middleware' => ['sentry', 'user.suspended']], function (Router $api) {

        $api->get('files/view/{name}', SystemController::class . '@fileView');
        $api->get('system/roles', SystemController::class . '@roleGetAll');
        $api->get('system/permissions', SystemController::class . '@permissionGetAll');

        $api->group(['prefix' => 'auth'], function (Router $api) {
            $api->post('login', 'App\\Api\\V1\\Controllers\\Auth\\LoginController@login');
            $api->post('signup/{role}', 'App\\Api\\V1\\Controllers\\Auth\\SignUpController@signUp');
            $api->post('recovery', 'App\\Api\\V1\\Controllers\\Auth\\ForgotPasswordController@sendResetEmail');
            $api->post('reset', 'App\\Api\\V1\\Controllers\\Auth\\ResetPasswordController@resetPassword');
            $api->post('logout', 'App\\Api\\V1\\Controllers\\Auth\\LogoutController@logout');
            $api->post('refresh', 'App\\Api\\V1\\Controllers\\Auth\\RefreshController@refresh');

//            Route::get('/auth/{provider}', 'SocialAuthController@redirectToProvider');
//            Route::get('/auth/{provider}/callback', 'SocialAuthController@handleProviderCallback');
        });

        $api->group(['middleware' => ['rk.auth']], function (Router $api) {

            $api->get('auth/me', UserController::class . '@me');
            $api->put('user/me', UserController::class . '@updateMe');

            $api->post('chat', ChatController::class . '@store');


            $api->post('user/invite', UserController::class . '@invite');
            $api->post('user/device/{registration_id}', UserController::class . '@addDevice');
            $api->get('parameter/key/{key}', ParameterController::class . '@indexByKey');
            $api->get('notifications', NotificationController::class . '@index');
            $api->get('notifications/unread', NotificationController::class . '@indexUnread');
            $api->get('users/roles', SystemController::class . '@roleGetAll');
            $api->get('parameter/keys', ParameterController::class . '@indexKeys');
            $api->resource('parameters', ParameterController::class, ['only' => ['show', 'index']]);
            $api->put('users/{id}/bank-account', UserController::class . '@updateBankAccount');
            $api->resource('users', UserController::class, ['only' => ['index', 'show']]);
            $api->resource('credit-cards', CreditCardController::class, ['except' => ['update']]);
            $api->put('credit-cards/{id}/default', CreditCardController::class . '@setDefault');
            $api->resource('orders', OrderController::class, ['except' => ['destroy', 'update']]);

//            $api->resource('payments', PaymentController::class, ['only' => ['store']]);
            $api->get('payments/pending', PaymentController::class . '@pending');
            $api->put('payments/{payment_id}/charge-with-credit-card/{credit_card_id}', PaymentController::class . '@chargeWithCreditCard');

            ///////    ARENA BACKEND     ///////
            $api->resource('payments', PaymentController::class, ['except' => ['store', 'destroy']]);

            ///////    ARENA BACKEND     ///////

            $api->group(['middleware' => ['role:admin']], function (Router $api) {

                $api->resource('users', UserController::class, ['except' => ['destroy', 'index', 'show']]);
                $api->resource('parameters', ParameterController::class, ['except' => ['destroy', 'show', 'index']]);
                $api->post('system/commands/{command}', SystemController::class . '@command');
                $api->post('users/{user_id}/role/{role_id}', UserController::class . '@roleAdd');
                $api->delete('users/{user_id}/role/{role_id}', UserController::class . '@roleDestroy');
            });


            $api->get('refresh', ['middleware' => 'rk.refresh', response()->json(['message' => 'Refreshed.'])]);
        });
    });
    $api->get('lab', function () {

    });

});
