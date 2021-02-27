<?php

use Dingo\Api\Routing\Router;
/** @var Router $api */
$api = app(Router::class);


$api->version('v1', function (Router $api) {

    $api->group(['middleware' => ['sentry', 'user.suspended']], function (Router $api) {

        \Rockapps\RkLaravel\Routes\Api::auth($api);

        $api->group(['middleware' => ['rk.auth']], function (Router $api) {

            $api->get('refresh', ['middleware' => 'rk.refresh', response()->json(['message' => 'Refreshed.'])]);
        });
    });
    $api->get('lab', function () {
        dd(123);
    });

});
