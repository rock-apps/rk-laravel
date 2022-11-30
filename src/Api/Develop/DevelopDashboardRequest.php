<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Rockapps\RkLaravel\Api\Address\AddressIndexRequest;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsFunnel;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsPie;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsSeries;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsTrend;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsValue;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Alert;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Card;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Description;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\DescriptionItem;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Divider;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Icon;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Image;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Result;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Tabs;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class DevelopDashboardRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new CustomPage($this->rules()))
            ->setPageProps(['url' => '/develop/dashboard'])
            ->addComponents([
                Alert::create('Sucesso!', "<ul><li>Linha 1</li><li>Linha 2</li></ul>")
                    ->setColsMedium(),
                Alert::create(
                    'Atenção!',
                    "Ocorreu um erro ao tentar processar sua informação. <a href='javascript:history.back()'>Voltar</a>.",
                    'error'
                )
                    ->setColsMedium()
            ])
            ->addComponents([
                Typography::createTitle('Gráficos e Métricas'),
                MetricsSeries::create('metric_serie')->setColsMedium(),
                MetricsTrend::create('metric_trend')->setColsMedium(),
                MetricsValue::create('metric_value')->setColsMedium(),
                MetricsPie::create('metric_pie')->setColsMedium(),
                MetricsFunnel::create('metric_funnel')->setColsMedium(),
            ])
            ->addComponents([
                Typography::createTitle('Results'),
                Result::create(
                    'Great, we have done all the operations!',
                    'info',
                    'Please check and modify the following information before resubmitting.',
                    [
                        Button::createButtonLink('Início', '/home')->setBlock(0),
                        Button::createButtonLink('Início2', '/home')->setBlock(0),
                    ]
                )->setColsMedium(),
                Result::create(
                    'Great, we have done all the operations!',
                    'error',
                    'Please check and modify the following information before resubmitting.',
                )
                    ->setIcon(
                        Icon::createFA('home', 50, 'red')
                            ->setComponentStyle([
                                'backgroundColor' => 'white',
                                'border' => '2px dashed red',
                                'borderRadius' => '50%',
                                '-moz-border-radius' => '50%',
                                '-webkit-border-radius' => '50%',
                            ])
                    )
                    ->setColsMedium(),
            ])
            ->addComponent(Divider::create('Grid / Colunas'))
            ->addComponent(
                Card::create([
                    Divider::create('Card child 1'),
                    Divider::create('Card child 2'),
                ], 'Card', [])
            )
            ->addComponents([
                Description::create(
                    [
                        DescriptionItem::create('desc.text', 'Texto', 'Carregando...'),
                        DescriptionItem::create('desc.currency', 'Moeda', 150.33, 3)
                            ->setFormatTypeCurrency(),
                        DescriptionItem::create('desc.html', 'HTML', 'loading', 3)
                            ->setFormatTypeHtml(),
                        DescriptionItem::create('desc.list', 'Lista', '---')
                            ->setFormatTypeOrderedList(),
                    ],
                    ['title' => 'Título Description'],
                    'description_field'
                )->setPropsToComponent([
                    'column' => 5,
                    'labelStyle' => [
                        'font-weight' => '700',
                    ],
                    'contentStyle' => [
                        'color' => 'grey'
                    ],
                ]),
            ])
            ->addComponents([
                Typography::createTitle('Imagens'),
                Image::create('image.field')
                    ->setPropsToComponent(['width'=>'100%','preview'=>false])
                    ->setColsMedium()
                ,
                Image::create()
                    ->setPropsToComponent(['width'=>'500px','src'=>'https://www.google.com/logos/doodles/2022/2022-world-cup-nov-30-6753651837110001-ladc.gif']),
                Image::create()
                    ->setPropsToComponent(['width'=>'500px','src'=>'https://www.erro.com/a.gif']),
                Image::create()
                    ->setPropsToComponent(['width'=>'500px','src'=>Constants::LOGO_RK_B64]),

            ])
            ->addComponent(
                Tabs::createTabs(
                    [
                        Tabs::createTabPaneChildren([
                            Divider::create('Card child 1'),
                            Divider::create('Card child 2'),
                        ], 'tab1'),
                        Tabs::createTabPane('Título TabpaneB', AddressIndexRequest::class),
                    ],
                    ['proptab' => 'propppp'],
                    'tab_field'
                )
            );
    }

    public function tableColumns()
    {
        return (new Table())
            ->addColumnLink('Código', '_table_id', '/customer/physic', 'id', '100px')
            ->addColumnString('Nome', 'name', 'texto da tooltip')
            ->addColumnDocument('Documento', 'document')
            ->addColumnCNPJ('CNPJ', 'cnpj')
            ->addColumnCPF('CPF', 'document')
            ->addColumnDate('Data de Atualização', 'updated_at')
//            ->addColumnLink('Empresa', 'company_name', '/companies', 'company_id')
//            ->addColumnBool('Ativo', 'active')
//            ->addColumnBool('Ativo Invertido', 'active', true)
//            ->addColumnNumber('Valor Unitário', 'unit_value', 3, 'R$', 'sufixo!')
//            ->addColumnPercent('Percentual', 'unit_value', 3, 'perc')
            ;
    }
}
