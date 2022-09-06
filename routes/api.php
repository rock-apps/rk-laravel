<?php

use App\SampleApi\SampleController;
use Dingo\Api\Routing\Router;
use Imdhemy\AppStore\Receipts\ReceiptResponse;
use Imdhemy\GooglePlay\Products\ProductPurchase;
use Imdhemy\GooglePlay\Subscriptions\SubscriptionPurchase;
use Imdhemy\Purchases\Facades\Product;
use Imdhemy\Purchases\Facades\Subscription;
use Rockapps\RkLaravel\Metrics\MetricsTrend;
use Rockapps\RkLaravel\Models\ORder;
use Rockapps\RkLaravel\Routes\Api;
use Rockapps\RkLaravel\Services\FakerService;


/** @var Router $api */
$api = app(Router::class);

$api->version('v1', function (Router $api) {
    $api->group(
        ['middleware' => ['sentry', 'user.suspended', 'rk.maintenance', 'log.request.before', 'log.request.after']],
        function (Router $api) {
            Api::fakerSupport($api);
            Api::auth($api);
            Api::campaigns($api);
            Api::terms($api);
            Api::webhooks($api);
            Api::validation($api);
            Api::system($api);


            $api->get('sample/test', SampleController::class . '@test');
            $api->post('sample/test', SampleController::class . '@testPost');
            $api->get('maintenance/off', SampleController::class . '@maintenanceOff');
            $api->get('maintenance/on', SampleController::class . '@maintenanceOn');

            $api->get('maintenance/force', function () {
                return ['data' => 'ok'];
            });

            $api->group(['middleware' => ['rk.auth', 'user.last.access']], function (Router $api) {
                $api->get('test/user-last-access', function () {
                    return ['data' => 'ok'];
                });
                Api::addresses($api);
                Api::assignees($api);
                Api::bankAccounts($api);
                Api::bankTransfers($api);
                Api::banners($api);
                Api::campaigns($api);
                Api::categories($api);
                Api::chats($api);
                Api::companies($api);
                Api::comments($api);
                Api::configuration($api);
                Api::configOptions($api);
                Api::creditCards($api);
                Api::customAttributes($api);
                Api::ordersVirtualUnits($api);
                Api::payments($api);
                Api::paymentMethods($api);
                Api::parameters($api);
                Api::permissions($api);
                Api::plans($api);
                Api::posts($api);
                Api::products($api);
                Api::roles($api);
                Api::search($api);
                Api::shippingMethods($api);
                Api::subscriptions($api);
                Api::teams($api);
                Api::userLogged($api);
                Api::users($api);
                Api::vouchers($api);

                $api->get('refresh', ['middleware' => 'rk.refresh', response()->json(['message' => 'Refreshed.'])]);
            });


            $api->group(['middleware' => ['role:admin']], function (Router $api) {
                Api::auditsAdmin($api);
                Api::bannersAdmin($api);
                Api::bankTransfersAdmin($api);
                Api::campaignsAdmin($api);
                Api::campaignElementsAdmin($api);
                Api::categoriesAdmin($api);
                Api::commentsAdmin($api);
                Api::companiesAdmin($api);
                Api::configOptionsAdmin($api);
                Api::mediasAdmin($api);
                Api::objectOptionsAdmin($api);
                Api::ordersVirtualUnitsAdmin($api);
                Api::parametersAdmin($api);
                Api::paymentsAdmin($api);
                Api::permissionsAdmin($api);
                Api::pushNotificationsAdmin($api);
                Api::plansAdmin($api);
                Api::productsAdmin($api);
                Api::rolesAdmin($api);
                Api::objectOptionsAdmin($api);
                Api::usersAdmin($api);
                Api::subscriptionsAdmin($api);
                Api::mailTemplatesAdmin($api);
                Api::variantsAdmin($api);
                Api::vouchersAdmin($api);
                Api::validation($api);
            });
        }
    );
    $api->get('faker', function () {
        $a = FakerService::getImageBase64(
            FakerService::IMAGE_TYPE_ANIMALS
        );
        $a = FakerService::getImageBase64(
            FakerService::IMAGE_TYPE_FASHION_CLOTHES
        );
//        dump($a);
        dd();
//        dd('faker');
    });
    $api->get('lab', function () {
        /**
         *
         * COMPRA GOOGLE
         *
         */
        $itemId = 'product_id';
        $token = 'purchase_token';

        Product::googlePlay()->id($itemId)->token($token)->acknowledge();
// You can optionally submit a developer payload
        Product::googlePlay()->id($itemId)->token($token)->acknowledge("your_developer_payload");

        /** @var ProductPurchase $productReceipt */
        $productReceipt = Product::googlePlay()->id($itemId)->token($token)->get();
        $productReceipt->getProductId();


        /**
         *
         *
         * COMPRA APPLE
         *
         */

        $receiptData = 'the_base64_encoded_receipt_data';
        /** @var ReceiptResponse $receiptResponse */
        $receiptResponse = Product::appStore()->receiptData($receiptData)->verifyReceipt();
        $receiptResponse->getReceipt()->getInApp();


        /**
         *
         *
         * SUBSCRIPTION GOOGLE
         *
         */
        $itemId = 'product_id';
        $token = 'purchase_token';

        Subscription::googlePlay()->id($itemId)->token($token)->acknowledge();
// You can optionally submit a developer payload
        Subscription::googlePlay()->id($itemId)->token($token)->acknowledge("your_developer_payload");

        /** @var SubscriptionPurchase $subscriptionReceipt */
        $subscriptionReceipt = Subscription::googlePlay()->id($itemId)->token($token)->get();
        $subscriptionReceipt->getStartTime();
        $subscriptionReceipt->getExpiryTime()->isFuture();
// You can optionally override the package name
        Subscription::googlePlay()->packageName('com.example.name')->id($itemId)->token($token)->get();


        /**
         *
         *
         * SUBSCRIPTION APPLE
         *
         *
         */
        // To verify a subscription receipt
        $receiptData = 'the_base64_encoded_receipt_data';
        $receiptResponse = Subscription::appStore()->receiptData($receiptData)->verifyReceipt();

// If the subscription is an auto-renewable one,
//call the renewable() method before the trigger method verifyReceipt()
        $receiptResponse = Subscription::appStore()->receiptData($receiptData)->renewable()->verifyReceipt();

// or you can omit the renewable() method and use the verifyRenewable() method instead
        $receiptResponse = Subscription::appStore()->receiptData($receiptData)->verifyRenewable();
        $receiptResponse->getStatus()->isValid();
        dd('lab');
    });

    $api->get('maintenance/force', function () {
        return ['data' => 'ok'];
    });

    $api->get('kpis/new-users', function () {
        return ['data' => 'ok'];

        $query = ORder::query();

        $t = new MetricsTrend(
            $query,
            MetricsTrend::RANGE_P1M,
            'created_at',
            MetricsTrend::GROUP_BY_DAYS,
            [
                'title' => 'Novos usuários Ativos'
            ]
        );

        return ['data' => $t->sum('total_value')];
    });
});
