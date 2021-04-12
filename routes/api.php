<?php

use Dingo\Api\Routing\Router;
use Rockapps\RkLaravel\Routes\Api;

/** @var Router $api */
$api = app(Router::class);

$api->version('v1', function (Router $api) {

    $api->group(['middleware' => ['sentry', 'user.suspended']], function (Router $api) {

        Api::auth($api);

        $api->group(['middleware' => ['rk.auth']], function (Router $api) {

            Api::userLogged($api);
            Api::users($api);
            Api::addresses($api);
            Api::categories($api);
            Api::creditCards($api);
            Api::bankAccounts($api);
            Api::bankTransfers($api);
            Api::banners($api);
            Api::configuration($api);
            Api::comments($api);
            Api::chats($api);
            Api::roles($api);
            Api::permissions($api);
            Api::payments($api);
            Api::subscriptions($api);

            $api->get('refresh', ['middleware' => 'rk.refresh', response()->json(['message' => 'Refreshed.'])]);
        });


        $api->group(['middleware' => ['role:admin']], function (Router $api) {
            Api::auditsAdmin($api);
            Api::bannersAdmin($api);
            Api::commentsAdmin($api);
            Api::categoriesAdmin($api);
            Api::parametersAdmin($api);
            Api::usersAdmin($api);
            Api::paymentsAdmin($api);
            Api::mediasAdmin($api);
            Api::rolesAdmin($api);
            Api::permissionsAdmin($api);
            Api::paymentsAdmin($api);
        });

    });
    $api->get('lab', function () {
        dd('lab');
    });

});
