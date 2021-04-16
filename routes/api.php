<?php

use Dingo\Api\Routing\Router;
use Rockapps\RkLaravel\Routes\Api;

/** @var Router $api */
$api = app(Router::class);

$api->version('v1', function (Router $api) {

    $api->group(['middleware' => ['sentry', 'user.suspended']], function (Router $api) {

        Api::auth($api);

        $api->group(['middleware' => ['rk.auth']], function (Router $api) {

            Api::addresses($api);
            Api::bankAccounts($api);
            Api::bankTransfers($api);
            Api::banners($api);
            Api::categories($api);
            Api::chats($api);
            Api::companies($api);
            Api::comments($api);
            Api::configuration($api);
            Api::creditCards($api);
            Api::payments($api);
            Api::parameters($api);
            Api::permissions($api);
            Api::products($api);
            Api::roles($api);
            Api::subscriptions($api);
            Api::userLogged($api);
            Api::users($api);

            $api->get('refresh', ['middleware' => 'rk.refresh', response()->json(['message' => 'Refreshed.'])]);
        });


        $api->group(['middleware' => ['role:admin']], function (Router $api) {
            Api::auditsAdmin($api);
            Api::bannersAdmin($api);
            Api::categoriesAdmin($api);
            Api::commentsAdmin($api);
            Api::companiesAdmin($api);
            Api::mediasAdmin($api);
            Api::parametersAdmin($api);
            Api::paymentsAdmin($api);
            Api::permissionsAdmin($api);
            Api::productsAdmin($api);
            Api::rolesAdmin($api);
            Api::usersAdmin($api);
            Api::subscriptionsAdmin($api);
        });

    });
    $api->get('lab', function () {
        dd('lab');
    });

});
