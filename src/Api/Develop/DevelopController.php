<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Metrics\MetricsTable;
use Rockapps\RkLaravel\Models\Post;

class DevelopController extends ControllerBase
{
    public function dashboard(Request $request): JsonResponse
    {
//        foreach (Post::all() as $post) {
//            MetaMessage::addFlash($post->title, $post->content);
//        }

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
//                'list'=>'abcdef;asdf'
                ],
                'post_table' => (new MetricsTable(
                    (new Table()), $data
                ))->build(),
                'description_field' => [
                    'itema' => ['label' => 'Teste A', 'value' => 'Valor'],
                    'itemb' => ['label' => 'Teste B', 'value' => 14567.3],
                    'itemc' => ['label' => 'Teste C', 'value' => 56.78],
//                    DescriptionItem::create([])
                ],
                'tab_field' => [
                    'itema' => ['label' => 'Teste A', 'value' => 'Valor'],
                    'itemb' => ['label' => 'Teste B', 'value' => 14567.3],
                    'itemc' => ['label' => 'Teste C', 'value' => 56.78],
//                    DescriptionItem::create([])
                ]
//            'payments_sum' => KpiService::getPaymentsSum($request->all()),
//            'orders_count' => KpiService::getNewOrders($request->all()),
            ])
        );
    }

}
