<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\Meta\MetaMessage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Metrics\MetricsTable;
use Rockapps\RkLaravel\Models\Post;

class DevelopController extends ControllerBase
{
    public function dashboard(Request $request): JsonResponse
    {
        $data = Post::limit(4)->orderByDesc('id')->get()->map(fn(Post $p) => $p->transform());

        return $this->showData(
            collect([
                'iframe_url' => 'https://globo.com',
                'desc' => [
                    'text' => 'texto',
                    'currency' => 2593.30,
                    'html' => '<pre>codigo</pre><h1>teste</h1>',
                    'list' => [
                        'linha1',
                        'linha2',
                    ],
                ],
                'post_table' => (new MetricsTable(
                    (new Table()), $data
                ))->build(),
                'tab_field' => [
                    'itema' => ['label' => 'Teste A', 'value' => 'Valor'],
                    'itemb' => ['label' => 'Teste B', 'value' => 14567.3],
                    'itemc' => ['label' => 'Teste C', 'value' => 56.78],
                ]
            ])
        );
    }

    public function meta(Request $request): JsonResponse
    {
        MetaMessage::addFlash('Título do Flash', 'flash1','Conteúdo do flash',);
        MetaMessage::addToast('Título do Toast', 'toast','Conteúdo do Toast','danger');
        MetaMessage::addPopup('Título do Popup', 'popup','Conteúdo do Popup','error');
        MetaMessage::addSocketChannel([
            'App.User.'.auth()->id()
        ]);
        MetaMessage::addSocketChannel([
            MetaMessage::createSocketChannel('private-App.Orders.Available', 'OrdersAvailable', [
                MetaMessage::SOCKET_ACTION_URL_REFRESH,
                MetaMessage::SOCKET_ACTION_TOAST,
                MetaMessage::SOCKET_ACTION_POPUP,
            ], 'order', true, null, 'order_available'),
//            ], RkReactRedux::ORDER, true, null, RkReactRedux::ORDERS_AVAILABLE),
        ]);

        return $this->showData(collect([]));
    }

}
