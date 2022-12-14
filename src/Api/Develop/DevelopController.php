<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Constants\Colors;
use Rockapps\RkLaravel\Helpers\Meta\MetaMessage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Metrics\MetricsBase;
use Rockapps\RkLaravel\Metrics\MetricsPie;
use Rockapps\RkLaravel\Metrics\MetricsSerie;
use Rockapps\RkLaravel\Metrics\MetricsTable;
use Rockapps\RkLaravel\Metrics\MetricsTrend;
use Rockapps\RkLaravel\Metrics\MetricsValue;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\User;

class DevelopController extends ControllerBase
{
    public function dashboard(Request $request): JsonResponse
    {
        $data = Post::limit(4)->orderByDesc('id')->get()->map(fn(Post $p) => $p->transform());


        return $this->showData(
            collect([
                'ribbon_title' => 'Label da Ribbon',
                'ribbon_color' => 'green',
                'ribbon_card_content' => 'Lorem Ipsum via Request',
                'link_prop_label' => 'Label do Button',
                'link_prop_label' => 'Label do Button',
                'custom_id' => 12345,
                'metric_pie' => $this->metricPie()->transformResult(),
                'metric_serie' => $this->metricSerie()->transformResult(),
                'metric_trend' => $this->metricTrend()->count(),
                'metric_value' => $this->metricValue()->count(),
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

    public function metricPie(): MetricsPie
    {
        $metric_pie = new MetricsPie(['title' => 'Metric Pie - Total de Usuários', 'decimals' => 0]);
        $metric_pie->addSerie('Ativo', 500, Colors::BLUE_400);
        $metric_pie->addSerie('Inativo', 278, Colors::GREY_300);

        return $metric_pie;
    }

    public function metricSerie(): MetricsSerie
    {
        $start = now()->subMonths(2)->format('Y-m-d');
        $end = now()->format('Y-m-d');

//        $query = User::query();

        $metric_serie = new MetricsSerie(
            MetricsTrend::GROUP_BY_DAYS,
            $start,
            $end,
            [
                'title' => 'Metric Serie - Usuários',
                'tooltip' => '',
                'position' => 20,
                'show_legend' => true,
            ]
        );

//
//        $metric_serie->addSerieByQuery(
//            User::query(),
//            'count',
//            'created_at',
//            'Usuários',
//            'user',
//            'red',
//            null,
//            null,
//            ['show_label' => true, 'dot' => false, 'type' => 'human_number', 'decimals' => 0]
//        );
//        $query = $goalResult->goalProgresses()->getQuery();
//
//        $metric->addSerieByQuery(
//            $query,
//            'sum',
//            'value',
//            'checked_in',
//            'Evolução',
//            'ev',
//            'blue',
//            null,
//            null,
//            ['show_label' => true, 'dot' => false, 'type' => 'human_number', 'decimals' => 1]
//        );

        $metric_serie->addSerieLinearProgress(
            'Previsto',
            'ev2',
            'grey',
            $start,
            $end,
            10,
            50,
            ['show_label' => false, 'dot' => false]
        );
        $metric_serie->addSerieLinearProgress(
            'Bar',
            'ev4',
            Colors::GREY_400,
            $start,
            $end,
            10,
            50,
            ['show_label' => false, 'dot' => false,'fill'=>Colors::GREY_200],
            MetricsSerie::SERIE_TYPE_BAR
        );

        $metric_serie->addSerieFixed(
            'Target em 70%',
            'ev3',
            'yellow',
            $start,
            $end,
            25,
            ['show_label' => false, 'dot' => false]
        );
        return $metric_serie;
    }

    public function metricTrend(): MetricsTrend
    {
        $query = User::query();

        return new MetricsTrend(
            $query,
            MetricsBase::RANGE_P12M,
            'created_at',
            MetricsTrend::GROUP_BY_MONTHS,
            [
                'title' => 'Metric Trend - Novos Usuários',
                'tooltip' => 'Tooltip Conteúdo',
                'decimals' => 0,
                'position' => 20,
            ]
        );
    }

    public function metricValue(): MetricsValue
    {
        $query = User::query();
        return new MetricsValue($query, MetricsBase::RANGE_P12M, 'created_at', [
            'title' => 'Metric Value - Usuários',
            'subtitle' => 'No mês atual',
            'decimal_ratio' => 0,
            'position' => 1,
        ]);
    }

    public function meta(Request $request): JsonResponse
    {
        MetaMessage::addFlash('Título do Flash', 'flash1', 'Conteúdo do flash');
        MetaMessage::addToast('Título do Toast', 'toast', 'Conteúdo do Toast', 'danger');
        MetaMessage::addPopup('Título do Popup', 'popup', 'Conteúdo do Popup', 'error');
        MetaMessage::addSocketChannel([
            'App.User.' . auth()->id()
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
