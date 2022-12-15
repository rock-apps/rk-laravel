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
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Ribbon;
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
            ->setReduxProps('ABC',['custom_id'=>'abc'])
            ->setPageProps(['url' => '/develop/dashboard'])

            ->addComponents([
                Typography::createTitle('Badges')->setColsFullWidth(),
                Ribbon::create([
                    Card::create([
                        Typography::createParagraph('conteúdo','ribbon_card_content')
                    ])->setColsFullWidth()
                ],'ribbon_title','ribbon_color')->setColsMedium(),
                Ribbon::create([
                    Card::create([
                        Typography::createParagraph('conteúdo','ribbon_card_content')
                    ])->setColsFullWidth()
                ],'Texto Red','red')->setColsMedium(),
            ])
            ->addComponents([
                Typography::createTitle('Dropdown')->setColsFullWidth(),
                Button::createDropdown('Dropdown',[
                    Button::createButtonLink('Button Link','/'),
                    Button::createButtonLinkProp(null,'/users','custom_id')
                        ->customize('Button Link Prop')
                ]),
                Button::createDropdown('Dropdown Link',[
                    Button::createButtonLink('Button Link','/'),
                    Button::createButtonLinkProp('link_prop_label','/users/','custom_id')
//                        ->customize('Button Link Prop')
                ])->customize('Dropdown Link','link','eye',0),
            ])
            ->addComponents([
                Typography::createTitle('Alert')->setColsFullWidth(),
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
                Typography::createTitle('Results e Ícones')->setColsFullWidth(),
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
            ->addComponents([
                Typography::createTitle('Cards')->setColsFullWidth(),
                Card::create([
                    Divider::create('Card child 1'),
                    Divider::create('Card child 2'),
                ], 'Card', [])
                    ->setPropsToComponent(['size'=>'small'])
                    ->setExtraComponents([
                        Button::createDropdown('Dropdown',[
                            Button::createButtonLink('Button Link','/'),
                            Button::createButtonLinkProp(null,'/users','custom_id')
                                ->customize('Button Link Prop')
                        ])
                            ->setComponentStyle(['margin'=>0,'padding'=>0])
                            ->customize('Opções','link'),
                    ])
                    ->setColsMedium(),
                Card::create([
                    Divider::create('Card child 1'),
                    Divider::create('Card child 2'),
                ], 'Card', [])
                    ->setPropsToComponent(['size'=>'small'])
                    ->setExtraComponents([
                        Button::createDropdown('Dropdown',[
                            Button::createButtonLink('Button Link','/'),
                            Button::createButtonLinkProp(null,'/users','custom_id')
                                ->customize('Button Link Prop')
                        ])
                            ->setComponentStyle(['margin'=>0,'padding'=>0])
                            ->customize('Opções','link'),
                    ])
                    ->setColsMedium()
            ])
            ->addComponents([
                Typography::createTitle('Descriptions')->setColsFullWidth(),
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
                Typography::createTitle('Images')->setColsFullWidth(),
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
                Typography::createTitle('Tabs')->setColsFullWidth(),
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

    public function tableColumns(): Table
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
